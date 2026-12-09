<?php

namespace Tests\Feature\Auth;

use App\Models\Family;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'no_kk' => '3273010199990001',
            'head_of_family_name' => 'Budi Santoso',
            'address_block' => 'Blok A No. 1',
            'occupancy_status' => 'tetap',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone_whatsapp' => '6281234567890',
            'password' => 'password',
            'password_confirmation' => 'password',
        ], $overrides);
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')->assertStatus(200);
    }

    public function test_new_user_registers_and_is_sent_to_verification(): void
    {
        $response = $this->post('/register', $this->payload());

        $this->assertAuthenticated();
        $response->assertRedirect(route('verifikasi.show'));
        $this->assertDatabaseHas('families', ['no_kk' => '3273010199990001']);
        $this->assertDatabaseHas('users', ['email' => 'budi@example.com', 'role' => 'warga']);
    }

    public function test_kk_can_only_have_one_account(): void
    {
        Family::factory()->create(['no_kk' => '3273010199990001']);

        $response = $this->post('/register', $this->payload());

        $response->assertSessionHasErrors('no_kk');
        $this->assertGuest();
    }
}
