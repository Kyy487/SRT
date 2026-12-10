<?php

namespace App\Services;

use App\Enums\ChangeType;
use App\Enums\Gender;
use App\Enums\Relationship;
use App\Enums\RequestStatus;
use App\Models\DataUpdateRequest;
use App\Models\FamilyMember;
use App\Models\User;
use App\Support\IdentityNumber;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DataUpdateApplyService
{
    public function __construct(private ActivityLogger $logger) {}

    public function apply(DataUpdateRequest $request, User $actor): void
    {
        if ($request->change_type === ChangeType::Verifikasi) {
            throw ValidationException::withMessages(['request' => 'Gunakan proses verifikasi.']);
        }

        if ($request->status !== RequestStatus::Pending) {
            throw ValidationException::withMessages(['request' => 'Pengajuan sudah diproses.']);
        }

        $payload = $request->payload ?? [];

        DB::transaction(function () use ($request, $actor, $payload) {
            match ($request->change_type) {
                ChangeType::Kelahiran => $this->applyBirth($request, $payload),
                ChangeType::Kematian, ChangeType::Pindah => $this->markNotAlive($request, $payload),
                ChangeType::UbahData => $this->applyChange($request, $payload),
                default => null,
            };

            $request->update([
                'status' => RequestStatus::Approved,
                'verified_by' => $actor->id,
            ]);

            $this->logger->log($actor, 'data_update.apply', $request, 'Perubahan data disetujui.', [
                'change_type' => $request->change_type->value,
                'family_id' => $request->family_id,
            ]);
        });
    }

    public function reject(DataUpdateRequest $request, User $actor, string $notes): void
    {
        if ($request->change_type === ChangeType::Verifikasi) {
            throw ValidationException::withMessages(['request' => 'Gunakan proses verifikasi.']);
        }

        if ($request->status !== RequestStatus::Pending) {
            throw ValidationException::withMessages(['request' => 'Pengajuan sudah diproses.']);
        }

        $request->update([
            'status' => RequestStatus::Rejected,
            'verified_by' => $actor->id,
            'admin_notes' => $notes,
        ]);

        $this->logger->log($actor, 'data_update.reject', $request, 'Perubahan data ditolak.', [
            'change_type' => $request->change_type->value,
            'family_id' => $request->family_id,
            'notes' => $notes,
        ]);
    }

    private function applyBirth(DataUpdateRequest $request, array $payload): void
    {
        $member = $payload['member'] ?? [];
        $nik = IdentityNumber::normalize($member['nik'] ?? null);
        $hash = IdentityNumber::hash($nik);

        $exists = FamilyMember::query()
            ->when($hash, fn ($q) => $q->where('nik_hash', $hash)->orWhere('nik', $nik))
            ->when(! $hash, fn ($q) => $q->whereRaw('1 = 0'))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages(['request' => 'NIK anggota sudah terdaftar.']);
        }

        FamilyMember::create([
            'family_id' => $request->family_id,
            'nik' => $nik,
            'full_name' => $member['full_name'],
            'gender' => Gender::from($member['gender']),
            'birth_date' => $member['birth_date'],
            'relationship' => Relationship::from($member['relationship'] ?? 'anak'),
            'occupation' => $member['occupation'] ?? null,
        ]);
    }

    private function markNotAlive(DataUpdateRequest $request, array $payload): void
    {
        $member = $this->memberOf($request, $payload['member_id'] ?? null);
        $member->update(['is_alive' => false]);
    }

    private function applyChange(DataUpdateRequest $request, array $payload): void
    {
        $member = $this->memberOf($request, $payload['member_id'] ?? null);
        $changes = array_filter([
            'occupation' => $payload['changes']['occupation'] ?? null,
            'full_name' => $payload['changes']['full_name'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        $member->update($changes);
    }

    private function memberOf(DataUpdateRequest $request, mixed $memberId): FamilyMember
    {
        $member = FamilyMember::where('id', $memberId)
            ->where('family_id', $request->family_id)
            ->first();

        if (! $member) {
            throw ValidationException::withMessages(['request' => 'Anggota keluarga tidak ditemukan.']);
        }

        return $member;
    }
}
