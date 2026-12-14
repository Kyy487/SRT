<?php

namespace App\Console\Commands;

use App\Models\DataUpdateRequest;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Support\IdentityNumber;
use Illuminate\Console\Command;

class CheckIdentityHashesCommand extends Command
{
    protected $signature = 'srt:check-identity-hashes';

    protected $description = 'Cek kesiapan CR-09C: hash/last4 identitas harus lengkap dan konsisten.';

    public function handle(): int
    {
        $issues = 0;

        $issues += $this->checkFamilies();
        $issues += $this->checkMembers();
        $issues += $this->checkVerificationPayloads();

        if ($issues === 0) {
            $this->info('OK: data identitas siap untuk tahap CR-09C (belum termasuk approval/drop migration).');

            return self::SUCCESS;
        }

        $this->error("Ditemukan {$issues} masalah. Jalankan srt:backfill-identity-hashes lalu cek ulang.");

        return self::FAILURE;
    }

    private function checkFamilies(): int
    {
        $issues = 0;
        $total = Family::query()->count();
        $missingHash = Family::query()->whereNull('no_kk_hash')->orWhere('no_kk_hash', '')->count();
        $missingLast4 = Family::query()->whereNull('no_kk_last4')->orWhere('no_kk_last4', '')->count();
        $missingEncrypted = Family::query()->whereNotNull('no_kk')->where(function ($q) {
            $q->whereNull('no_kk_encrypted')->orWhere('no_kk_encrypted', '');
        })->count();

        $this->line("Families: total={$total}, missing_hash={$missingHash}, missing_last4={$missingLast4}, missing_encrypted={$missingEncrypted}");
        $issues += $missingHash + $missingLast4 + $missingEncrypted;

        $mismatch = 0;
        Family::query()->whereNotNull('no_kk')->orderBy('id')->chunkById(100, function ($families) use (&$mismatch): void {
            foreach ($families as $family) {
                $plain = $family->plainNoKk() ?? IdentityNumber::normalize($family->no_kk);
                if ($plain === null) {
                    continue;
                }
                if ($family->no_kk_hash !== IdentityNumber::hash($plain) || $family->no_kk_last4 !== IdentityNumber::last4($plain)) {
                    $mismatch++;
                }
            }
        });
        $this->line("Families mismatch hash/last4 vs plaintext: {$mismatch}");
        $issues += $mismatch;

        return $issues;
    }

    private function checkMembers(): int
    {
        $issues = 0;
        $total = FamilyMember::query()->count();
        $missingHash = FamilyMember::query()->whereNull('nik_hash')->orWhere('nik_hash', '')->count();
        $missingLast4 = FamilyMember::query()->whereNull('nik_last4')->orWhere('nik_last4', '')->count();
        $missingEncrypted = FamilyMember::query()->whereNotNull('nik')->where(function ($q) {
            $q->whereNull('nik_encrypted')->orWhere('nik_encrypted', '');
        })->count();

        $this->line("Members: total={$total}, missing_hash={$missingHash}, missing_last4={$missingLast4}, missing_encrypted={$missingEncrypted}");
        $issues += $missingHash + $missingLast4 + $missingEncrypted;

        $mismatch = 0;
        FamilyMember::query()->whereNotNull('nik')->orderBy('id')->chunkById(100, function ($members) use (&$mismatch): void {
            foreach ($members as $member) {
                $plain = $member->plainNik() ?? IdentityNumber::normalize($member->nik);
                if ($plain === null) {
                    continue;
                }
                if ($member->nik_hash !== IdentityNumber::hash($plain) || $member->nik_last4 !== IdentityNumber::last4($plain)) {
                    $mismatch++;
                }
            }
        });
        $this->line("Members mismatch hash/last4 vs plaintext: {$mismatch}");
        $issues += $mismatch;

        return $issues;
    }

    private function checkVerificationPayloads(): int
    {
        $issues = 0;
        $missing = 0;

        DataUpdateRequest::query()->where('change_type', 'verifikasi')->orderBy('id')->chunkById(100, function ($requests) use (&$missing): void {
            foreach ($requests as $request) {
                $payload = $request->payload ?? [];
                $nik = $payload['nik'] ?? null;
                if (! is_string($nik) || $nik === '') {
                    continue;
                }
                $normalized = IdentityNumber::normalize($nik);
                if (($payload['nik_hash'] ?? null) !== IdentityNumber::hash($normalized) || ($payload['nik_last4'] ?? null) !== IdentityNumber::last4($normalized)) {
                    $missing++;
                }
            }
        });

        $this->line("Verification payload mismatch: {$missing}");
        $issues += $missing;

        return $issues;
    }
}
