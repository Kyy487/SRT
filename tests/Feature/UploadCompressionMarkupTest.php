<?php

namespace Tests\Feature;

use App\Models\DuesBill;
use App\Models\Family;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UploadCompressionMarkupTest extends TestCase
{
    use RefreshDatabase;

    public function test_verification_upload_inputs_enable_client_side_compression(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('verifikasi.show'))
            ->assertOk()
            ->assertSee('data-compress-image', false)
            ->assertSee('kk_photo_status', false)
            ->assertSee('ktp_photo_status', false);
    }

    public function test_dues_payment_upload_input_enables_client_side_compression(): void
    {
        $family = Family::factory()->create();
        $user = User::factory()->create(['family_id' => $family->id]);
        $bill = DuesBill::factory()->for($family)->create([
            'amount' => 50000,
            'paid_amount' => 0,
        ]);

        $this->actingAs($user)
            ->get(route('iuran.show', $bill))
            ->assertOk()
            ->assertSee('data-compress-image', false)
            ->assertSee('Foto akan disiapkan otomatis; PDF tidak diubah.', false);
    }
}
