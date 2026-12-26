<?php

namespace Tests\Feature\Api\V1;

use App\Enums\ComplaintCategory;
use App\Enums\ComplaintStatus;
use App\Enums\DuesBillStatus;
use App\Enums\DuesFrequency;
use App\Enums\DuesPaymentStatus;
use App\Enums\DuesType;
use App\Enums\GuestReportStatus;
use App\Enums\Role;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\GuestReport;
use App\Models\User;
use App\Services\DuesBillingService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class WorkflowApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_analytics_supports_periods_and_fallback_and_blocks_warga(): void
    {
        $this->travelTo(now()->startOfMonth()->addDays(10)->setTime(10, 0));

        $family = Family::factory()->create(['is_bansos_recipient' => true]);
        $warga = User::factory()->create(['family_id' => $family->id, 'role' => Role::Warga]);
        $admin = User::factory()->pengurus()->create();

        FamilyMember::factory()->create(['family_id' => $family->id, 'is_alive' => true]);
        FamilyMember::factory()->create(['family_id' => $family->id, 'is_alive' => false]);

        GuestReport::factory()->create([
            'family_id' => $family->id,
            'reported_by' => $warga->id,
            'visit_at' => now()->addDay(),
        ]);
        GuestReport::factory()->create([
            'family_id' => $family->id,
            'reported_by' => $warga->id,
            'visit_at' => now()->subMonthNoOverflow()->startOfMonth()->addDays(2),
        ]);

        Sanctum::actingAs($warga);
        $this->getJson('/api/v1/admin/analytics')->assertForbidden();

        Sanctum::actingAs($admin);
        $this->getJson('/api/v1/admin/analytics?period=month')
            ->assertOk()
            ->assertJsonPath('period', 'month')
            ->assertJsonPath('members', 1)
            ->assertJsonPath('guests_total', 1);

        $this->getJson('/api/v1/admin/analytics?period=quarter')
            ->assertOk()
            ->assertJsonPath('period', 'quarter')
            ->assertJsonPath('guests_total', 2);

        $this->getJson('/api/v1/admin/analytics?period=year')
            ->assertOk()
            ->assertJsonPath('period', 'year');

        $this->getJson('/api/v1/admin/analytics?period=invalid')
            ->assertOk()
            ->assertJsonPath('period', 'month');
    }

    public function test_complaint_api_flow_validation_isolation_and_transitions(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->pengurus()->create();

        Sanctum::actingAs($owner);

        $this->postJson('/api/v1/complaints', [
            'category' => ComplaintCategory::Keamanan->value,
            'title' => 'Lampu mati',
            'description' => 'Gang gelap.',
            'latitude' => -6.9,
        ])->assertStatus(422)->assertJsonValidationErrors(['latitude']);

        $created = $this->postJson('/api/v1/complaints', [
            'category' => ComplaintCategory::Kebersihan->value,
            'title' => 'Sampah menumpuk',
            'description' => 'Belum diangkut.',
            'latitude' => -6.786,
            'longitude' => 106.957,
        ])->assertCreated();

        $complaintId = $created->json('complaint.id');

        Sanctum::actingAs($other);
        $this->getJson('/api/v1/complaints/'.$complaintId)->assertForbidden();

        Sanctum::actingAs($admin);
        $this->postJson('/api/v1/admin/complaints/'.$complaintId.'/status', [
            'status' => ComplaintStatus::Ditolak->value,
        ])->assertStatus(422)->assertJsonValidationErrors(['note']);

        $this->postJson('/api/v1/admin/complaints/'.$complaintId.'/status', [
            'status' => ComplaintStatus::Diproses->value,
            'note' => 'Sedang dicek.',
        ])->assertOk()->assertJsonPath('complaint.status', ComplaintStatus::Diproses->value);

        $this->postJson('/api/v1/admin/complaints/'.$complaintId.'/status', [
            'status' => ComplaintStatus::Selesai->value,
            'note' => 'Sudah dibersihkan.',
        ])->assertOk()->assertJsonPath('complaint.status', ComplaintStatus::Selesai->value);

        $this->postJson('/api/v1/admin/complaints/'.$complaintId.'/status', [
            'status' => ComplaintStatus::Ditolak->value,
            'note' => 'Sudah final.',
        ])->assertStatus(422)->assertJsonValidationErrors(['status']);
    }

    public function test_dues_api_partial_payment_verify_reject_resubmit_and_isolation(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->pengurus()->create();

        $bill = DuesBill::factory()->create([
            'family_id' => $owner->family_id,
            'type' => DuesType::Sampah,
            'frequency' => DuesFrequency::Bulanan,
            'amount' => 50000,
            'paid_amount' => 0,
            'status' => DuesBillStatus::BelumBayar,
        ]);

        $pay = fn (int $amount) => $this->post('/api/v1/dues/'.$bill->id.'/pay', [
            'paid_amount' => $amount,
            'paid_at' => now()->toDateString(),
            'proof' => UploadedFile::fake()->create('bukti.pdf', 50, 'application/pdf'),
        ], ['Accept' => 'application/json']);

        Sanctum::actingAs($other);
        $pay(10000)->assertForbidden();

        Sanctum::actingAs($owner);
        $pay(60000)->assertStatus(422)->assertJsonValidationErrors(['paid_amount']);
        $this->assertSame([], Storage::disk('local')->allFiles("dues/{$owner->family_id}"));

        $pay(20000)->assertOk();
        $firstPayment = DuesPayment::firstOrFail();

        $pay(10000)->assertStatus(422)->assertJsonValidationErrors(['paid_amount']);

        Sanctum::actingAs($admin);
        $this->postJson('/api/v1/admin/dues/payments/'.$firstPayment->id.'/reject', [
            'admin_notes' => 'Bukti buram.',
        ])->assertOk()->assertJsonPath('payment.status', DuesPaymentStatus::Rejected->value);

        $this->assertSame(0, $bill->refresh()->paid_amount);

        Sanctum::actingAs($owner);
        $pay(20000)->assertOk();
        $secondPayment = DuesPayment::where('status', DuesPaymentStatus::Pending)->firstOrFail();

        Sanctum::actingAs($admin);
        $this->postJson('/api/v1/admin/dues/payments/'.$secondPayment->id.'/verify')->assertOk();
        $this->assertSame(DuesBillStatus::Sebagian, $bill->refresh()->status);

        Sanctum::actingAs($owner);
        $pay(30000)->assertOk();
        $thirdPayment = DuesPayment::where('status', DuesPaymentStatus::Pending)->firstOrFail();

        Sanctum::actingAs($admin);
        $this->postJson('/api/v1/admin/dues/payments/'.$thirdPayment->id.'/verify')->assertOk();
        $this->assertSame(DuesBillStatus::Lunas, $bill->refresh()->status);

        Sanctum::actingAs($owner);
        $pay(1000)->assertForbidden();
    }

    public function test_dues_billing_service_detects_cross_frequency_overlap_as_conflicts(): void
    {
        Family::factory()->count(2)->create();
        $admin = User::factory()->pengurus()->create();
        $familyCount = Family::count();
        $service = app(DuesBillingService::class);

        $monthly = $service->generate(
            DuesType::Sampah,
            DuesFrequency::Bulanan,
            CarbonImmutable::parse('2026-12-05'),
            null,
            null,
            $admin,
        );
        $this->assertSame($familyCount, $monthly['created']);
        $this->assertSame(0, $monthly['skipped']);
        $this->assertSame(0, $monthly['conflicts']);

        $duplicateMonthly = $service->generate(
            DuesType::Sampah,
            DuesFrequency::Bulanan,
            CarbonImmutable::parse('2026-12-20'),
            null,
            null,
            $admin,
        );
        $this->assertSame(0, $duplicateMonthly['created']);
        $this->assertSame($familyCount, $duplicateMonthly['skipped']);
        $this->assertSame(0, $duplicateMonthly['conflicts']);

        $overlappingWeekly = $service->generate(
            DuesType::Sampah,
            DuesFrequency::Mingguan,
            CarbonImmutable::parse('2026-12-09'),
            null,
            null,
            $admin,
        );
        $this->assertSame(0, $overlappingWeekly['created']);
        $this->assertSame(0, $overlappingWeekly['skipped']);
        $this->assertSame($familyCount, $overlappingWeekly['conflicts']);
    }

    public function test_guest_api_validation_and_cancel_rules(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $visitAt = now()->addDay()->setMinute(0)->setSecond(0);

        $payload = [
            'guest_name' => 'Tamu Uji',
            'guest_phone' => '6281234567890',
            'guest_count' => 2,
            'guest_address' => 'Jl. Mawar No. 5',
            'purpose' => 'Silaturahmi',
            'visit_at' => $visitAt->format('Y-m-d H:i:s'),
            'leave_at' => $visitAt->copy()->addHours(3)->format('Y-m-d H:i:s'),
        ];

        Sanctum::actingAs($owner);

        $this->postJson('/api/v1/guests', array_merge($payload, ['guest_phone' => '081234567890']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['guest_phone']);

        $this->postJson('/api/v1/guests', array_merge($payload, [
            'visit_at' => now()->subDay()->format('Y-m-d H:i:s'),
            'leave_at' => null,
        ]))->assertStatus(422)->assertJsonValidationErrors(['visit_at']);

        $this->postJson('/api/v1/guests', array_merge($payload, [
            'leave_at' => $visitAt->copy()->subHour()->format('Y-m-d H:i:s'),
        ]))->assertStatus(422)->assertJsonValidationErrors(['leave_at']);

        $created = $this->postJson('/api/v1/guests', $payload)
            ->assertCreated()
            ->assertJsonPath('guest.status', GuestReportStatus::Dilaporkan->value);

        $guestId = $created->json('guest.id');

        Sanctum::actingAs($other);
        $this->postJson('/api/v1/guests/'.$guestId.'/cancel', ['note' => 'Coba batal'])
            ->assertForbidden();

        Sanctum::actingAs($owner);
        $this->postJson('/api/v1/guests/'.$guestId.'/cancel', ['note' => 'Batal datang'])
            ->assertOk()
            ->assertJsonPath('guest.status', GuestReportStatus::Dibatalkan->value);

        $finished = GuestReport::factory()->create([
            'family_id' => $owner->family_id,
            'reported_by' => $owner->id,
            'status' => GuestReportStatus::Selesai,
        ]);

        $this->postJson('/api/v1/guests/'.$finished->id.'/cancel', ['note' => 'Sudah selesai'])
            ->assertForbidden();
    }
}
