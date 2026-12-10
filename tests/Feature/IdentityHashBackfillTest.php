<?php

namespace Tests\Feature;

use App\Models\Family;
use App\Models\FamilyMember;
use App\Support\IdentityNumber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class IdentityHashBackfillTest extends TestCase
{
    use RefreshDatabase;

    public function test_family_and_member_save_dual_write_identity_hash_columns(): void
    {
        $family = Family::factory()->create(['no_kk' => '3273010199998888']);
        $member = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010199997777',
        ]);

        $this->assertSame('3273010199998888', $family->fresh()->no_kk);
        $this->assertSame(IdentityNumber::hash('3273010199998888'), $family->fresh()->no_kk_hash);
        $this->assertSame('8888', $family->fresh()->no_kk_last4);
        $this->assertSame('3273010199998888', IdentityNumber::decrypt($family->fresh()->no_kk_encrypted));

        $this->assertSame('3273010199997777', $member->fresh()->nik);
        $this->assertSame(IdentityNumber::hash('3273010199997777'), $member->fresh()->nik_hash);
        $this->assertSame('7777', $member->fresh()->nik_last4);
        $this->assertSame('3273010199997777', IdentityNumber::decrypt($member->fresh()->nik_encrypted));
    }

    public function test_backfill_command_fills_missing_identity_hash_columns(): void
    {
        $family = Family::factory()->create(['no_kk' => '3273010199990001']);
        $member = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010199990002',
        ]);

        Family::query()->whereKey($family->id)->update([
            'no_kk_hash' => null,
            'no_kk_encrypted' => null,
            'no_kk_last4' => null,
        ]);
        FamilyMember::query()->whereKey($member->id)->update([
            'nik_hash' => null,
            'nik_encrypted' => null,
            'nik_last4' => null,
        ]);

        Artisan::call('srt:backfill-identity-hashes');

        $family->refresh();
        $member->refresh();

        $this->assertSame(IdentityNumber::hash('3273010199990001'), $family->no_kk_hash);
        $this->assertSame('0001', $family->no_kk_last4);
        $this->assertSame('3273010199990001', IdentityNumber::decrypt($family->no_kk_encrypted));

        $this->assertSame(IdentityNumber::hash('3273010199990002'), $member->nik_hash);
        $this->assertSame('0002', $member->nik_last4);
        $this->assertSame('3273010199990002', IdentityNumber::decrypt($member->nik_encrypted));
    }
}
