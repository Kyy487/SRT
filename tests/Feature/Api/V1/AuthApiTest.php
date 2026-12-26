<?php

namespace Tests\Feature\Api\V1;

use App\Enums\OccupancyStatus;
use App\Enums\VerificationStatus;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_new_kk_creates_family_and_unverified_user(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'no_kk' => '3273010101019001',
            'head_of_family_name' => 'Kepala Baru',
            'address_block' => 'Blok Z No. 1',
            'occupancy_status' => OccupancyStatus::Tetap->value,
            'name' => 'Warga Baru',
            'email' => 'baru@srt.test',
            'phone_whatsapp' => '6281234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['token', 'user' => ['id', 'email', 'verification_status', 'family']])
            ->assertJsonPath('user.verification_status', VerificationStatus::Unverified->value);

        $this->assertDatabaseHas('families', [
            'no_kk' => '3273010101019001',
            'head_of_family_name' => 'Kepala Baru',
            'address_block' => 'Blok Z No. 1',
        ]);
    }

    public function test_register_with_existing_kk_joins_family_without_overwriting_data(): void
    {
        $existing = Family::factory()->create([
            'no_kk' => '3273010101019002',
            'head_of_family_name' => 'Kepala Lama',
            'address_block' => 'Blok A No. 1',
            'occupancy_status' => OccupancyStatus::Tetap,
        ]);

        $response = $this->postJson('/api/v1/auth/register', [
            'no_kk' => '3273010101019002',
            'head_of_family_name' => 'Coba Timpa',
            'address_block' => 'Blok Palsu',
            'occupancy_status' => OccupancyStatus::Kos->value,
            'name' => 'Anggota Kedua',
            'email' => 'kedua@srt.test',
            'phone_whatsapp' => '6281234567891',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.family.id', $existing->id)
            ->assertJsonPath('user.family.head_of_family_name', 'Kepala Lama');

        $this->assertDatabaseCount('families', 1);
        $this->assertSame('Kepala Lama', $existing->fresh()->head_of_family_name);
        $this->assertSame('Blok A No. 1', $existing->fresh()->address_block);
    }

    public function test_login_mode_b_succeeds_for_matching_family_and_member(): void
    {
        $family = Family::factory()->create(['no_kk' => '3273010101019010']);
        $member = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101019011',
        ]);
        $user = User::factory()->create([
            'family_id' => $family->id,
            'member_id' => $member->id,
            'password' => 'password',
        ]);

        $this->postJson('/api/v1/auth/login', [
            'mode' => 'kk',
            'no_kk' => '3273010101019010',
            'nik' => '3273010101019011',
            'password' => 'password',
        ])->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_login_mode_b_rejects_mismatched_family_no_kk_with_other_family_nik(): void
    {
        Family::factory()->create(['no_kk' => '3273010101019020']);

        $familyB = Family::factory()->create(['no_kk' => '3273010101019021']);
        $memberB = FamilyMember::factory()->create([
            'family_id' => $familyB->id,
            'nik' => '3273010101019022',
        ]);
        User::factory()->create([
            'family_id' => $familyB->id,
            'member_id' => $memberB->id,
            'password' => 'password',
        ]);

        $this->postJson('/api/v1/auth/login', [
            'mode' => 'kk',
            'no_kk' => '3273010101019020',
            'nik' => '3273010101019022',
            'password' => 'password',
        ])->assertStatus(422)->assertJsonValidationErrors(['no_kk']);
    }

    public function test_logout_revokes_current_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('mobile')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
