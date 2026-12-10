<?php

namespace App\Services;

use App\Enums\GuestReportStatus;
use App\Models\GuestReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GuestReportService
{
    public function __construct(private ActivityLogger $logger) {}

    public function create(User $user, array $data): GuestReport
    {
        return DB::transaction(function () use ($user, $data) {
            $report = GuestReport::create([
                'family_id' => $user->family_id,
                'reported_by' => $user->id,
                'guest_name' => $data['guest_name'],
                'guest_phone' => $data['guest_phone'],
                'guest_count' => $data['guest_count'],
                'guest_address' => $data['guest_address'],
                'purpose' => $data['purpose'],
                'visit_at' => $data['visit_at'],
                'leave_at' => $data['leave_at'] ?? null,
                'vehicle_plate' => $data['vehicle_plate'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => GuestReportStatus::Dilaporkan,
            ]);

            $this->logger->log($user, 'guest_report.create', $report, 'Laporan tamu dibuat oleh warga.');

            return $report;
        });
    }

    public function transition(GuestReport $report, User $actor, GuestReportStatus $target, ?string $note): GuestReport
    {
        return DB::transaction(function () use ($report, $actor, $target, $note) {
            $locked = GuestReport::whereKey($report->id)->lockForUpdate()->firstOrFail();

            if (! $locked->status->canTransitionTo($target)) {
                throw ValidationException::withMessages([
                    'status' => 'Status laporan tamu tidak dapat diubah ke '.$target->label().'.',
                ]);
            }

            if ($target === GuestReportStatus::Dibatalkan && blank($note)) {
                throw ValidationException::withMessages([
                    'note' => 'Alasan wajib diisi saat membatalkan laporan tamu.',
                ]);
            }

            $locked->update(['status' => $target]);

            $this->logger->log($actor, 'guest_report.status', $locked, 'Status laporan tamu diubah ke '.$target->label().'.', [
                'status' => $target->value,
                'note' => $note,
            ]);

            return $locked;
        });
    }
}
