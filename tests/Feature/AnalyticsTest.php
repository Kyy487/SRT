<?php

namespace Tests\Feature;

use App\Enums\ComplaintCategory;
use App\Enums\ComplaintStatus;
use App\Enums\DuesBillStatus;
use App\Enums\DuesFrequency;
use App\Enums\DuesType;
use App\Enums\GuestReportStatus;
use App\Enums\LetterStatus;
use App\Enums\LetterType;
use App\Enums\OccupancyStatus;
use App\Models\Complaint;
use App\Models\DuesBill;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\GuestReport;
use App\Models\LetterRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengurus_can_view_analytics_summary(): void
    {
        $this->travelTo(now()->startOfMonth()->addDays(10)->setTime(10, 0));

        $family = Family::factory()->create([
            'occupancy_status' => OccupancyStatus::Tetap,
            'is_bansos_recipient' => true,
        ]);
        $otherFamily = Family::factory()->create([
            'occupancy_status' => OccupancyStatus::Kontrak,
        ]);

        $warga = User::factory()->create(['family_id' => $family->id]);
        $pengurus = User::factory()->pengurus()->create(['family_id' => $otherFamily->id]);

        foreach ([2, 10, 30, 65] as $age) {
            FamilyMember::factory()->create([
                'family_id' => $family->id,
                'birth_date' => now()->subYears($age)->toDateString(),
            ]);
        }

        LetterRequest::create([
            'user_id' => $warga->id,
            'letter_type' => LetterType::Domisili,
            'purpose_description' => 'Membuka rekening.',
            'attachment_path' => 'letters/domisili.pdf',
            'status' => LetterStatus::MenungguVerifikasi,
        ]);
        LetterRequest::create([
            'user_id' => $warga->id,
            'letter_type' => LetterType::Usaha,
            'purpose_description' => 'Keperluan usaha.',
            'attachment_path' => 'letters/usaha.pdf',
            'status' => LetterStatus::Selesai,
        ]);

        DuesBill::factory()->create([
            'family_id' => $family->id,
            'type' => DuesType::Sampah,
            'frequency' => DuesFrequency::Bulanan,
            'amount' => 100000,
            'paid_amount' => 50000,
            'status' => DuesBillStatus::Sebagian,
        ]);
        DuesBill::factory()->create([
            'family_id' => $otherFamily->id,
            'type' => DuesType::Kas,
            'frequency' => DuesFrequency::Bulanan,
            'amount' => 50000,
            'paid_amount' => 50000,
            'status' => DuesBillStatus::Lunas,
        ]);

        Complaint::create([
            'family_id' => $family->id,
            'reported_by' => $warga->id,
            'category' => ComplaintCategory::Kebersihan,
            'title' => 'Sampah menumpuk',
            'description' => 'Sampah di depan blok menumpuk.',
            'status' => ComplaintStatus::Baru,
        ]);
        Complaint::create([
            'family_id' => $family->id,
            'reported_by' => $warga->id,
            'category' => ComplaintCategory::Keamanan,
            'title' => 'Lampu jalan mati',
            'description' => 'Lampu jalan depan blok mati.',
            'status' => ComplaintStatus::Selesai,
        ]);

        GuestReport::factory()->create([
            'family_id' => $family->id,
            'reported_by' => $warga->id,
            'guest_count' => 2,
            'visit_at' => now()->addDay(),
            'status' => GuestReportStatus::Dilaporkan,
        ]);
        GuestReport::factory()->create([
            'family_id' => $otherFamily->id,
            'reported_by' => $pengurus->id,
            'guest_count' => 3,
            'visit_at' => now()->addDays(2),
            'status' => GuestReportStatus::Selesai,
        ]);

        $response = $this->actingAs($pengurus)
            ->get(route('admin.analitik.index', ['period' => 'month']));

        $response->assertOk()->assertViewHas('period', 'month');

        $data = $response->viewData('data');

        $this->assertSame(2, $data['population']['families']);
        $this->assertSame(4, $data['population']['members']);
        $this->assertSame(1, $data['population']['bansos']);
        $this->assertSame(2, $data['letters']['total']);
        $this->assertSame(150000, $data['dues']['billed']);
        $this->assertSame(100000, $data['dues']['paid']);
        $this->assertSame(50000, $data['dues']['outstanding']);
        $this->assertSame(66.7, $data['dues']['collection_rate']);
        $this->assertSame(2, $data['complaints']['total']);
        $this->assertSame(2, $data['guests']['total']);
        $this->assertSame(5, $data['guests']['guests']);
    }

    public function test_quarter_period_includes_previous_month_guest_report(): void
    {
        $this->travelTo(now()->startOfMonth()->addDays(10)->setTime(10, 0));

        $family = Family::factory()->create();
        $pengurus = User::factory()->pengurus()->create(['family_id' => $family->id]);

        GuestReport::factory()->create([
            'family_id' => $family->id,
            'reported_by' => $pengurus->id,
            'visit_at' => now()->addDay(),
        ]);
        GuestReport::factory()->create([
            'family_id' => $family->id,
            'reported_by' => $pengurus->id,
            'visit_at' => now()->subMonthNoOverflow()->startOfMonth()->addDays(2),
        ]);

        $month = $this->actingAs($pengurus)
            ->get(route('admin.analitik.index', ['period' => 'month']))
            ->viewData('data');
        $quarter = $this->actingAs($pengurus)
            ->get(route('admin.analitik.index', ['period' => 'quarter']))
            ->viewData('data');

        $this->assertSame(1, $month['guests']['total']);
        $this->assertSame(2, $quarter['guests']['total']);
    }

    public function test_invalid_period_falls_back_to_current_month(): void
    {
        $pengurus = User::factory()->pengurus()->create();

        $this->actingAs($pengurus)
            ->get(route('admin.analitik.index', ['period' => 'invalid']))
            ->assertOk()
            ->assertViewHas('period', 'month');
    }

    public function test_warga_cannot_view_analytics(): void
    {
        $warga = User::factory()->create();

        $this->actingAs($warga)
            ->get(route('admin.analitik.index'))
            ->assertForbidden();
    }
}
