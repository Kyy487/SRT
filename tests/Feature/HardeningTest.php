<?php

namespace Tests\Feature;

use App\Enums\DuesBillStatus;
use App\Enums\DuesPaymentStatus;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class HardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_backup_and_recalculate_commands_are_registered(): void
    {
        $commands = Artisan::all();

        $this->assertArrayHasKey('srt:backup', $commands);
        $this->assertArrayHasKey('srt:dues:recalculate', $commands);
    }

    public function test_recalculate_rebuilds_paid_amount_and_status(): void
    {
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();
        $bill = DuesBill::factory()->create([
            'family_id' => $user->family_id,
            'amount' => 50000,
            'paid_amount' => 0,
            'status' => DuesBillStatus::BelumBayar,
        ]);

        DuesPayment::factory()->create([
            'dues_bill_id' => $bill->id,
            'paid_amount' => 15000,
            'status' => DuesPaymentStatus::Verified,
            'verified_by' => $pengurus->id,
            'verified_at' => now(),
        ]);

        $this->artisan('srt:dues:recalculate')->assertExitCode(0);

        $bill->refresh();
        $this->assertSame(15000, $bill->paid_amount);
        $this->assertSame(DuesBillStatus::Sebagian, $bill->status);
    }
}
