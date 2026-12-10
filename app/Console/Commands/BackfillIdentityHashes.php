<?php

namespace App\Console\Commands;

use App\Models\DataUpdateRequest;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Support\IdentityNumber;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

class BackfillIdentityHashes extends Command
{
    protected $signature = 'srt:backfill-identity-hashes {--chunk=100} {--dry-run}';

    protected $description = 'Backfill hash/encrypted/last4 untuk NIK dan No.KK lama.';

    public function handle(): int
    {
        $chunk = max(1, (int) $this->option('chunk'));
        $dryRun = (bool) $this->option('dry-run');

        $familyCount = $this->backfillFamilies($chunk, $dryRun);
        $memberCount = $this->backfillMembers($chunk, $dryRun);
        $requestCount = $this->backfillVerificationPayloads($chunk, $dryRun);

        $this->info("Families updated: {$familyCount}");
        $this->info("Family members updated: {$memberCount}");
        $this->info("Verification payloads updated: {$requestCount}");

        return self::SUCCESS;
    }

    private function backfillFamilies(int $chunk, bool $dryRun): int
    {
        $updated = 0;

        Family::query()
            ->whereNotNull('no_kk')
            ->where(function (Builder $query): void {
                $query->whereNull('no_kk_hash')
                    ->orWhereNull('no_kk_encrypted')
                    ->orWhereNull('no_kk_last4');
            })
            ->orderBy('id')
            ->chunkById($chunk, function ($families) use (&$updated, $dryRun): void {
                foreach ($families as $family) {
                    $attributes = $this->familyAttributes($family->no_kk);

                    if (! $this->needsUpdate($family, $attributes)) {
                        continue;
                    }

                    $updated++;

                    if (! $dryRun) {
                        $family->forceFill($attributes)->saveQuietly();
                    }
                }
            });

        return $updated;
    }

    private function backfillMembers(int $chunk, bool $dryRun): int
    {
        $updated = 0;

        FamilyMember::query()
            ->whereNotNull('nik')
            ->where(function (Builder $query): void {
                $query->whereNull('nik_hash')
                    ->orWhereNull('nik_encrypted')
                    ->orWhereNull('nik_last4');
            })
            ->orderBy('id')
            ->chunkById($chunk, function ($members) use (&$updated, $dryRun): void {
                foreach ($members as $member) {
                    $attributes = $this->memberAttributes($member->nik);

                    if (! $this->needsUpdate($member, $attributes)) {
                        continue;
                    }

                    $updated++;

                    if (! $dryRun) {
                        $member->forceFill($attributes)->saveQuietly();
                    }
                }
            });

        return $updated;
    }

    private function backfillVerificationPayloads(int $chunk, bool $dryRun): int
    {
        $updated = 0;

        DataUpdateRequest::query()
            ->where('change_type', 'verifikasi')
            ->orderBy('id')
            ->chunkById($chunk, function ($requests) use (&$updated, $dryRun): void {
                foreach ($requests as $request) {
                    $payload = $request->payload ?? [];
                    $nik = $payload['nik'] ?? null;

                    if (! is_string($nik) || $nik === '') {
                        continue;
                    }

                    $attributes = [
                        'nik' => IdentityNumber::normalize($nik),
                        'nik_hash' => IdentityNumber::hash($nik),
                        'nik_last4' => IdentityNumber::last4($nik),
                    ];

                    $changes = [];
                    foreach ($attributes as $key => $value) {
                        if (($payload[$key] ?? null) !== $value) {
                            $payload[$key] = $value;
                            $changes[$key] = $value;
                        }
                    }

                    if ($changes === []) {
                        continue;
                    }

                    $updated++;

                    if (! $dryRun) {
                        $request->forceFill(['payload' => $payload])->saveQuietly();
                    }
                }
            });

        return $updated;
    }

    private function familyAttributes(?string $noKk): array
    {
        return [
            'no_kk' => IdentityNumber::normalize($noKk),
            'no_kk_hash' => IdentityNumber::hash($noKk),
            'no_kk_encrypted' => IdentityNumber::encrypt($noKk),
            'no_kk_last4' => IdentityNumber::last4($noKk),
        ];
    }

    private function memberAttributes(?string $nik): array
    {
        return [
            'nik' => IdentityNumber::normalize($nik),
            'nik_hash' => IdentityNumber::hash($nik),
            'nik_encrypted' => IdentityNumber::encrypt($nik),
            'nik_last4' => IdentityNumber::last4($nik),
        ];
    }

    private function needsUpdate(object $model, array $attributes): bool
    {
        foreach ($attributes as $key => $value) {
            if ($model->{$key} !== $value) {
                return true;
            }
        }

        return false;
    }
}
