<?php

namespace Tests\Feature;

use App\Enums\DuesBillStatus;
use App\Enums\DuesPaymentStatus;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Models\Family;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DuesFlowTest extends TestCase
{
    use RefreshDatabase;

    private function billFor(User $user, int $amount = 50000): DuesBill
    {
        $start = Carbon::parse('2026-12-01');

        return DuesBill::factory()->create([
            'family_id' => $user->family_id,
            'type' => 'sampah',
            'frequency' => 'bulanan',
            'period_start' => $start->toDateString(),
            'period_end' => $start->copy()->endOfMonth()->toDateString(),
            'amount' => $amount,
            'paid_amount' => 0,
            'status' => DuesBillStatus::BelumBayar,
        ]);
    }

    private function payload(int $amount): array
    {
        return [
            'paid_amount' => $amount,
            'paid_at' => now()->toDateString(),
            'proof' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ];
    }

    public function test_generate_creates_bills_and_skips_duplicates(): void
    {
        Family::factory()->count(2)->create();
        $pengurus = User::factory()->pengurus()->create();
        $expected = Family::count();
        $payload = [
            'type' => 'sampah',
            'frequency' => 'bulanan',
            'period_start' => '2026-12-10',
        ];

        $this->actingAs($pengurus)->post(route('admin.iuran.store'), $payload)
            ->assertRedirect(route('admin.iuran.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseCount('dues_bills', $expected);
        $this->assertDatabaseHas('dues_bills', [
            'type' => 'sampah',
            'frequency' => 'bulanan',
            'period_start' => '2026-12-01 00:00:00',
            'period_end' => '2026-12-31 00:00:00',
            'amount' => 50000,
        ]);

        $this->actingAs($pengurus)->post(route('admin.iuran.store'), $payload)->assertRedirect();

        $this->assertDatabaseCount('dues_bills', $expected);
    }

    public function test_partial_payment_then_verify_then_pay_off(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();
        $bill = $this->billFor($user);

        $this->actingAs($user)->post(route('iuran.pay', $bill), $this->payload(20000))
            ->assertRedirect(route('iuran.show', $bill));

        $payment = DuesPayment::firstOrFail();
        $this->assertSame(DuesPaymentStatus::Pending, $payment->status);
        $this->assertSame(20000, $payment->paid_amount);
        $this->assertSame(0, $bill->refresh()->paid_amount);
        Storage::disk('local')->assertExists($payment->proof_path);

        $this->actingAs($pengurus)->post(route('admin.iuran.verify', $payment))->assertRedirect();

        $bill->refresh();
        $this->assertSame(20000, $bill->paid_amount);
        $this->assertSame(DuesBillStatus::Sebagian, $bill->status);
        $this->assertSame(DuesPaymentStatus::Verified, $payment->refresh()->status);
        $this->assertSame($pengurus->id, $payment->verified_by);

        $this->actingAs($user)->post(route('iuran.pay', $bill), $this->payload(30000))->assertRedirect();
        $second = DuesPayment::where('status', DuesPaymentStatus::Pending)->firstOrFail();
        $this->actingAs($pengurus)->post(route('admin.iuran.verify', $second))->assertRedirect();

        $bill->refresh();
        $this->assertSame(50000, $bill->paid_amount);
        $this->assertSame(DuesBillStatus::Lunas, $bill->status);
        $this->assertSame(0, $bill->outstanding());

        $this->actingAs($user)->post(route('iuran.pay', $bill), $this->payload(1000))->assertForbidden();
    }

    public function test_overpayment_is_rejected(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $bill = $this->billFor($user, 50000);

        $this->actingAs($user)->post(route('iuran.pay', $bill), $this->payload(60000))
            ->assertSessionHasErrors('paid_amount');

        $this->assertDatabaseCount('dues_payments', 0);
    }

    public function test_second_pending_payment_is_blocked(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $bill = $this->billFor($user);
        DuesPayment::factory()->create([
            'dues_bill_id' => $bill->id,
            'paid_amount' => 10000,
            'status' => DuesPaymentStatus::Pending,
        ]);

        $this->actingAs($user)->post(route('iuran.pay', $bill), $this->payload(10000))
            ->assertSessionHasErrors('paid_amount');

        $this->assertDatabaseCount('dues_payments', 1);
    }

    public function test_rejected_payment_does_not_reduce_bill_and_can_be_resubmitted(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();
        $bill = $this->billFor($user);

        $this->actingAs($user)->post(route('iuran.pay', $bill), $this->payload(20000));
        $payment = DuesPayment::firstOrFail();

        $this->actingAs($pengurus)->post(route('admin.iuran.reject', $payment), [
            'admin_notes' => 'Bukti tidak jelas.',
        ])->assertRedirect();

        $this->assertSame(DuesPaymentStatus::Rejected, $payment->refresh()->status);
        $this->assertSame('Bukti tidak jelas.', $payment->admin_notes);
        $this->assertSame(0, $bill->refresh()->paid_amount);
        $this->assertSame(DuesBillStatus::BelumBayar, $bill->status);

        $this->actingAs($user)->post(route('iuran.pay', $bill), $this->payload(20000))
            ->assertRedirect();
        $this->assertDatabaseCount('dues_payments', 2);
    }

    public function test_other_warga_cannot_pay_someone_elses_bill(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $bill = $this->billFor($owner);

        $this->actingAs($other)->post(route('iuran.pay', $bill), $this->payload(10000))
            ->assertForbidden();

        $this->assertDatabaseCount('dues_payments', 0);
    }

    public function test_admin_can_export_csv(): void
    {
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();
        $bill = $this->billFor($user);

        $response = $this->actingAs($pengurus)->get(route('admin.iuran.export'));

        $response->assertOk();
        $this->assertStringContainsString($bill->family->maskedNoKk(), $response->streamedContent());
        $this->assertStringNotContainsString($bill->family->no_kk, $response->streamedContent());
        $this->assertStringContainsString('Nominal', $response->streamedContent());
    }
}
