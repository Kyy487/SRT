<?php

namespace App\Services;

use App\Enums\ComplaintCategory;
use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ComplaintService
{
    public function __construct(private ActivityLogger $logger) {}

    public function create(User $user, array $data): Complaint
    {
        return DB::transaction(function () use ($user, $data) {
            $complaint = Complaint::create([
                'family_id' => $user->family_id,
                'reported_by' => $user->id,
                'category' => ComplaintCategory::from($data['category']),
                'title' => $data['title'],
                'description' => $data['description'],
                'photo_path' => $data['photo_path'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'location_text' => $data['location_text'] ?? null,
                'status' => ComplaintStatus::Baru,
            ]);

            $complaint->updates()->create([
                'actor_id' => $user->id,
                'status_after' => ComplaintStatus::Baru,
                'note' => 'Pengaduan dibuat.',
            ]);

            $this->logger->log($user, 'complaint.create', $complaint, 'Pengaduan dibuat oleh warga.');

            return $complaint;
        });
    }

    public function transition(Complaint $complaint, User $actor, ComplaintStatus $target, ?string $note): Complaint
    {
        return DB::transaction(function () use ($complaint, $actor, $target, $note) {
            $locked = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();

            if (! $locked->status->canTransitionTo($target)) {
                throw ValidationException::withMessages([
                    'status' => 'Status pengaduan tidak dapat diubah ke '.$target->label().'.',
                ]);
            }

            if ($target === ComplaintStatus::Ditolak && blank($note)) {
                throw ValidationException::withMessages([
                    'note' => 'Catatan wajib diisi saat menolak pengaduan.',
                ]);
            }

            $locked->update(['status' => $target]);

            $locked->updates()->create([
                'actor_id' => $actor->id,
                'status_after' => $target,
                'note' => $note,
            ]);

            $this->logger->log($actor, 'complaint.status', $locked, 'Status pengaduan diubah ke '.$target->label().'.', [
                'status' => $target->value,
                'note' => $note,
            ]);

            return $locked;
        });
    }
}
