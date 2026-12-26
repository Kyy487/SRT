<?php

namespace App\Services;

use App\Enums\ChangeType;
use App\Enums\Gender;
use App\Enums\Relationship;
use App\Enums\RequestStatus;
use App\Enums\VerificationStatus;
use App\Models\DataUpdateRequest;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\User;
use App\Support\IdentityNumber;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VerificationService
{
    public function __construct(
        private EligibilityService $eligibility,
        private ActivityLogger $logger,
    ) {}

    public function submit(User $user, array $data, string $kkPath, string $ktpPath): void
    {
        $relationship = Relationship::from($data['ktp_relationship']);
        $birth = Carbon::parse($data['ktp_birth_date']);

        if (! $this->eligibility->isEligible($birth, $relationship)) {
            throw ValidationException::withMessages([
                'verification' => 'Belum memenuhi syarat verifikasi (harus >=17 tahun atau sudah menikah).',
            ]);
        }

        $nik = IdentityNumber::normalize($data['ktp_nik']);

        $payload = [
            'nik' => $nik,
            'nik_hash' => IdentityNumber::hash($nik),
            'nik_last4' => IdentityNumber::last4($nik),
            'gender' => $data['ktp_gender'],
            'birth_date' => $data['ktp_birth_date'],
            'relationship' => $data['ktp_relationship'],
            'kk_photo_path' => $kkPath,
            'ktp_photo_path' => $ktpPath,
        ];

        DB::transaction(function () use ($user, $payload, $kkPath) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($lockedUser->isApproved()) {
                throw ValidationException::withMessages([
                    'verification' => 'Akun Anda sudah terverifikasi.',
                ]);
            }

            if ($lockedUser->verification_status === VerificationStatus::Pending) {
                throw ValidationException::withMessages([
                    'verification' => 'Pengajuan verifikasi Anda sedang ditinjau.',
                ]);
            }

            if ($this->pendingNikExists($payload['nik'])) {
                throw ValidationException::withMessages([
                    'verification' => 'NIK sedang dalam proses verifikasi pada akun lain.',
                ]);
            }

            DataUpdateRequest::create([
                'family_id' => $lockedUser->family_id,
                'requested_by' => $lockedUser->id,
                'change_type' => ChangeType::Verifikasi,
                'payload' => $payload,
                'supporting_doc_path' => $kkPath,
                'status' => RequestStatus::Pending,
            ]);

            $lockedUser->update(['verification_status' => VerificationStatus::Pending]);

            $this->logger->log($lockedUser, 'verification.submit', $lockedUser, 'Pengajuan verifikasi akun dikirim.');
        });
    }

    public function approve(DataUpdateRequest $request, User $actor): void
    {
        try {
            DB::transaction(function () use ($request, $actor) {
                Family::whereKey($request->family_id)->lockForUpdate()->firstOrFail();

                $request->refresh();
                $this->guardProcessable($request);

                $payload = $request->payload;
                $relationship = Relationship::from($payload['relationship']);
                $birth = Carbon::parse($payload['birth_date']);

                if (! $this->eligibility->isEligible($birth, $relationship)) {
                    throw ValidationException::withMessages([
                        'verification' => 'Tidak memenuhi syarat verifikasi (harus >=17 tahun atau sudah menikah).',
                    ]);
                }

                $nik = IdentityNumber::normalize($payload['nik'] ?? null);
                $nikHash = IdentityNumber::hash($nik);

                $existing = FamilyMember::query()
                    ->when($nikHash, fn ($q) => $q->where('nik_hash', $nikHash)->orWhere('nik', $nik))
                    ->when(! $nikHash, fn ($q) => $q->whereRaw('1 = 0'))
                    ->first();

                if ($existing && $existing->family_id !== $request->family_id) {
                    throw ValidationException::withMessages([
                        'verification' => 'NIK sudah terdaftar pada KK lain.',
                    ]);
                }

                if ($existing && User::where('member_id', $existing->id)->exists()) {
                    throw ValidationException::withMessages([
                        'verification' => 'NIK sudah memiliki akun.',
                    ]);
                }

                if ($relationship === Relationship::KepalaKeluarga) {
                    $otherHead = FamilyMember::query()
                        ->where('family_id', $request->family_id)
                        ->where('relationship', Relationship::KepalaKeluarga)
                        ->when($nikHash, fn ($q) => $q->where(function ($inner) use ($nikHash) {
                            $inner->where('nik_hash', '!=', $nikHash)->orWhereNull('nik_hash');
                        })->where(function ($inner) use ($nik) {
                            $inner->whereNull('nik')->orWhere('nik', '!=', $nik);
                        }))
                        ->exists();

                    if ($otherHead) {
                        throw ValidationException::withMessages([
                            'verification' => 'KK sudah memiliki kepala keluarga.',
                        ]);
                    }
                }

                $member = $existing ?? FamilyMember::create([
                    'family_id' => $request->family_id,
                    'nik' => $nik,
                    'full_name' => $request->requester->name,
                    'gender' => Gender::from($payload['gender']),
                    'birth_date' => $payload['birth_date'],
                    'relationship' => $relationship,
                ]);

                $request->requester->update([
                    'member_id' => $member->id,
                    'verification_status' => VerificationStatus::Approved,
                    'verified_by' => $actor->id,
                    'verified_at' => now(),
                ]);

                $request->update([
                    'status' => RequestStatus::Approved,
                    'verified_by' => $actor->id,
                ]);

                $this->logger->log($actor, 'verification.approve', $request, 'Verifikasi akun disetujui.', [
                    'member_id' => $member->id,
                    'user_id' => $request->requested_by,
                ]);
            });
        } catch (QueryException $e) {
            if ($this->isUniqueViolation($e)) {
                throw ValidationException::withMessages([
                    'verification' => 'NIK sudah memiliki akun atau terdaftar pada KK lain.',
                ]);
            }

            throw $e;
        }
    }

    public function reject(DataUpdateRequest $request, User $actor, string $notes): void
    {
        DB::transaction(function () use ($request, $actor, $notes) {
            $locked = DataUpdateRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();
            $this->guardProcessable($locked);

            $locked->update([
                'status' => RequestStatus::Rejected,
                'verified_by' => $actor->id,
                'admin_notes' => $notes,
            ]);

            $locked->requester->update([
                'verification_status' => VerificationStatus::Rejected,
            ]);

            $this->logger->log($actor, 'verification.reject', $locked, 'Verifikasi akun ditolak.', [
                'user_id' => $locked->requested_by,
                'notes' => $notes,
            ]);
        });
    }

    private function pendingNikExists(?string $nik): bool
    {
        $normalized = IdentityNumber::normalize($nik);
        $hash = IdentityNumber::hash($normalized);

        return DataUpdateRequest::query()
            ->where('change_type', ChangeType::Verifikasi)
            ->where('status', RequestStatus::Pending)
            ->where(function ($query) use ($normalized, $hash): void {
                $query->where('payload->nik', $normalized);

                if ($hash !== null) {
                    $query->orWhere('payload->nik_hash', $hash);
                }
            })
            ->exists();
    }

    private function isUniqueViolation(QueryException $e): bool
    {
        $message = strtolower($e->getMessage());

        return str_contains($message, 'unique constraint')
            || str_contains($message, 'duplicate entry');
    }

    private function guardProcessable(DataUpdateRequest $request): void
    {
        if ($request->change_type !== ChangeType::Verifikasi) {
            throw ValidationException::withMessages(['verification' => 'Bukan pengajuan verifikasi.']);
        }

        if ($request->status !== RequestStatus::Pending) {
            throw ValidationException::withMessages(['verification' => 'Pengajuan sudah diproses.']);
        }
    }
}
