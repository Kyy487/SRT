<?php

namespace Tests\Feature\Auth;

use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_approved_warga_can_authenticate_with_email(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'mode' => 'email',
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_unverified_user_is_redirected_to_verification(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->post('/login', [
            'mode' => 'email',
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('verifikasi.show'));
    }

    public function test_pengurus_is_redirected_to_admin_dashboard(): void
    {
        $user = User::factory()->pengurus()->create();

        $response = $this->post('/login', [
            'mode' => 'email',
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_approved_user_can_authenticate_with_kk_and_nik(): void
    {
        $family = Family::factory()->create(['no_kk' => '3273010101010001']);
        $member = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101010002',
        ]);
        $user = User::factory()->create([
            'family_id' => $family->id,
            'member_id' => $member->id,
        ]);

        $response = $this->post('/login', [
            'mode' => 'kk',
            'no_kk' => '3273010101010001',
            'nik' => '3273010101010002',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_kk_and_nik_login_resolves_the_correct_account_in_a_multi_account_family(): void
    {
        $family = Family::factory()->create(['no_kk' => '3273010101010001']);
        $father = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101010002',
        ]);
        $child = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101010003',
        ]);
        User::factory()->create([
            'family_id' => $family->id,
            'member_id' => $father->id,
        ]);
        $childUser = User::factory()->create([
            'family_id' => $family->id,
            'member_id' => $child->id,
        ]);

        $response = $this->post('/login', [
            'mode' => 'kk',
            'no_kk' => '3273010101010001',
            'nik' => '3273010101010003',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($childUser);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'mode' => 'email',
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_kk_and_nik_login_uses_hash_when_plaintext_differs(): void
    {
        $family = Family::factory()->create(['no_kk' => '3273010101010001']);
        $member = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101010002',
        ]);
        $user = User::factory()->create([
            'family_id' => $family->id,
            'member_id' => $member->id,
        ]);

        Family::query()->whereKey($family->id)->update(['no_kk' => '0000000000000001']);
        FamilyMember::query()->whereKey($member->id)->update(['nik' => '0000000000000002']);

        $response = $this->post('/login', [
            'mode' => 'kk',
            'no_kk' => '3273010101010001',
            'nik' => '3273010101010002',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
