<?php

namespace Tests\Feature\Auth;

use App\Enums\OccupancyStatus;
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
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'warga',
            'member_id' => null,
        ]);
    }

    public function test_user_can_join_existing_kk_without_family_data(): void
    {
        $family = Family::factory()->create(['no_kk' => '3273010199990001']);

        $response = $this->post('/register', $this->payload([
            'head_of_family_name' => '',
            'address_block' => '',
            'occupancy_status' => '',
            'name' => 'Ani Santoso',
            'email' => 'ani@example.com',
            'phone_whatsapp' => '6281234567891',
        ]));

        $response->assertRedirect(route('verifikasi.show'));
        $this->assertAuthenticated();
        $this->assertDatabaseCount('families', 1);
        $this->assertDatabaseHas('users', [
            'email' => 'ani@example.com',
            'family_id' => $family->id,
            'member_id' => null,
        ]);
    }

    public function test_existing_family_data_is_not_overwritten_when_joining(): void
    {
        $family = Family::factory()->create([
            'no_kk' => '3273010199990001',
            'head_of_family_name' => 'Budi Santoso',
            'address_block' => 'Blok A No. 1',
            'occupancy_status' => OccupancyStatus::Tetap,
        ]);

        $this->post('/register', $this->payload([
            'head_of_family_name' => 'Nama Lain',
            'address_block' => 'Blok Z',
            'occupancy_status' => 'kontrak',
            'name' => 'Ani Santoso',
            'email' => 'ani@example.com',
            'phone_whatsapp' => '6281234567891',
        ]))->assertRedirect(route('verifikasi.show'));

        $family->refresh();

        $this->assertSame('Budi Santoso', $family->head_of_family_name);
        $this->assertSame('Blok A No. 1', $family->address_block);
        $this->assertSame(OccupancyStatus::Tetap, $family->occupancy_status);
    }

    public function test_new_kk_requires_family_data(): void
    {
        $response = $this->post('/register', $this->payload([
            'no_kk' => '3273010199990002',
            'head_of_family_name' => '',
            'address_block' => '',
            'occupancy_status' => '',
        ]));

        $response->assertSessionHasErrors([
            'head_of_family_name',
            'address_block',
            'occupancy_status',
        ]);
        $this->assertGuest();
        $this->assertDatabaseCount('families', 0);
    }

    public function test_user_can_join_existing_kk_by_hash_when_plaintext_differs(): void
    {
        $family = Family::factory()->create(['no_kk' => '3273010199990001']);
        Family::query()->whereKey($family->id)->update(['no_kk' => '0000000000000099']);

        $response = $this->post('/register', $this->payload([
            'head_of_family_name' => '',
            'address_block' => '',
            'occupancy_status' => '',
            'name' => 'Ani Santoso',
            'email' => 'ani@example.com',
            'phone_whatsapp' => '6281234567891',
        ]));

        $response->assertRedirect(route('verifikasi.show'));
        $this->assertAuthenticated();
        $this->assertDatabaseCount('families', 1);
        $this->assertDatabaseHas('users', [
            'email' => 'ani@example.com',
            'family_id' => $family->id,
        ]);
    }
}
