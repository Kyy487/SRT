<?php

namespace App\Services;

use App\Enums\ChangeType;
use App\Enums\Gender;
use App\Enums\Relationship;
use App\Enums\RequestStatus;
use App\Enums\VerificationStatus;
use App\Models\DataUpdateRequest;
use App\Models\FamilyMember;
use App\Models\User;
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
        $payload = [
            'nik' => $data['ktp_nik'],
            'gender' => $data['ktp_gender'],
            'birth_date' => $data['ktp_birth_date'],
            'relationship' => $data['ktp_relationship'],
            'kk_photo_path' => $kkPath,
            'ktp_photo_path' => $ktpPath,
        ];

        DB::transaction(function () use ($user, $payload, $kkPath) {
            DataUpdateRequest::create([
                'family_id' => $user->family_id,
                'requested_by' => $user->id,
                'change_type' => ChangeType::Verifikasi,
                'payload' => $payload,
                'supporting_doc_path' => $kkPath,
                'status' => RequestStatus::Pending,
            ]);

            $user->update(['verification_status' => VerificationStatus::Pending]);

            $this->logger->log($user, 'verification.submit', $user, 'Pengajuan verifikasi akun dikirim.');
        });
    }

    public function approve(DataUpdateRequest $request, User $actor): void
    {
        $this->guardProcessable($request);

        $payload = $request->payload;
        $relationship = Relationship::from($payload['relationship']);
        $birth = Carbon::parse($payload['birth_date']);

        if (! $this->eligibility->isEligible($birth, $relationship)) {
            throw ValidationException::withMessages([
                'verification' => 'Tidak memenuhi syarat verifikasi (harus >=17 tahun atau sudah menikah).',
            ]);
        }

        $existing = FamilyMember::where('nik', $payload['nik'])->first();
        if ($existing && $existing->family_id !== $request->family_id) {
            throw ValidationException::withMessages([
                'verification' => 'NIK sudah terdaftar pada KK lain.',
            ]);
        }

        DB::transaction(function () use ($request, $actor, $payload, $relationship, $existing) {
            $member = $existing ?? FamilyMember::create([
                'family_id' => $request->family_id,
                'nik' => $payload['nik'],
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
    }

    public function reject(DataUpdateRequest $request, User $actor, string $notes): void
    {
        $this->guardProcessable($request);

        DB::transaction(function () use ($request, $actor, $notes) {
            $request->update([
                'status' => RequestStatus::Rejected,
                'verified_by' => $actor->id,
                'admin_notes' => $notes,
            ]);

            $request->requester->update([
                'verification_status' => VerificationStatus::Rejected,
            ]);

            $this->logger->log($actor, 'verification.reject', $request, 'Verifikasi akun ditolak.', [
                'user_id' => $request->requested_by,
                'notes' => $notes,
            ]);
        });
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
