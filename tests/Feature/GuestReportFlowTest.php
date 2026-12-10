<?php

namespace Tests\Feature;

use App\Enums\GuestReportStatus;
use App\Models\ActivityLog;
use App\Models\GuestReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestReportFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_can_create_guest_report(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tamu.store'), $this->payload());

        $report = GuestReport::firstOrFail();
        $response->assertRedirect(route('tamu.show', $report));
        $this->assertSame($user->family_id, $report->family_id);
        $this->assertSame($user->id, $report->reported_by);
        $this->assertSame(GuestReportStatus::Dilaporkan, $report->status);
        $this->assertTrue(ActivityLog::where('action', 'guest_report.create')->exists());
    }

    public function test_guest_phone_must_use_628_format(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('tamu.store'), $this->payload([
            'guest_phone' => '081234567890',
        ]))->assertSessionHasErrors('guest_phone');

        $this->assertDatabaseCount('guest_reports', 0);
    }

    public function test_visit_time_cannot_be_in_the_past(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('tamu.store'), $this->payload([
            'visit_at' => now()->subDay()->format('Y-m-d H:i:s'),
            'leave_at' => null,
        ]))->assertSessionHasErrors('visit_at');

        $this->assertDatabaseCount('guest_reports', 0);
    }

    public function test_leave_time_must_be_after_visit_time(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('tamu.store'), $this->payload([
            'leave_at' => now()->addDay()->subHour()->format('Y-m-d H:i:s'),
        ]))->assertSessionHasErrors('leave_at');

        $this->assertDatabaseCount('guest_reports', 0);
    }

    public function test_other_warga_cannot_view_guest_report(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $report = GuestReport::factory()->create([
            'family_id' => $owner->family_id,
            'reported_by' => $owner->id,
        ]);

        $this->actingAs($other)->get(route('tamu.show', $report))->assertForbidden();
    }

    public function test_owner_can_cancel_guest_report_with_note(): void
    {
        $user = User::factory()->create();
        $report = GuestReport::factory()->create([
            'family_id' => $user->family_id,
            'reported_by' => $user->id,
        ]);

        $this->actingAs($user)->post(route('tamu.cancel', $report), [
            'note' => 'Tamu batal datang.',
        ])->assertRedirect();

        $this->assertSame(GuestReportStatus::Dibatalkan, $report->refresh()->status);
        $this->assertTrue(ActivityLog::where('action', 'guest_report.status')->exists());
    }

    public function test_owner_cannot_cancel_final_guest_report(): void
    {
        $user = User::factory()->create();
        $report = GuestReport::factory()->create([
            'family_id' => $user->family_id,
            'reported_by' => $user->id,
            'status' => GuestReportStatus::Selesai,
        ]);

        $this->actingAs($user)->post(route('tamu.cancel', $report), [
            'note' => 'Terlambat batal.',
        ])->assertForbidden();
    }

    public function test_pengurus_can_complete_guest_report(): void
    {
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();
        $report = GuestReport::factory()->create([
            'family_id' => $user->family_id,
            'reported_by' => $user->id,
        ]);

        $this->actingAs($pengurus)->post(route('admin.tamu.status', $report), [
            'status' => 'selesai',
        ])->assertRedirect();

        $this->assertSame(GuestReportStatus::Selesai, $report->refresh()->status);
        $this->assertTrue(ActivityLog::where('action', 'guest_report.status')->exists());
    }

    public function test_admin_cancel_requires_note_and_rejects_final_transition(): void
    {
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();
        $report = GuestReport::factory()->create([
            'family_id' => $user->family_id,
            'reported_by' => $user->id,
        ]);

        $this->actingAs($pengurus)->post(route('admin.tamu.status', $report), [
            'status' => 'dibatalkan',
        ])->assertSessionHasErrors('note');

        $this->assertSame(GuestReportStatus::Dilaporkan, $report->refresh()->status);

        $report->update(['status' => GuestReportStatus::Selesai]);

        $this->actingAs($pengurus)->post(route('admin.tamu.status', $report), [
            'status' => 'dibatalkan',
            'note' => 'Sudah selesai.',
        ])->assertSessionHasErrors('status');

        $this->assertSame(GuestReportStatus::Selesai, $report->refresh()->status);
    }

    public function test_guest_report_pages_render_for_owner_and_pengurus(): void
    {
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();
        $report = GuestReport::factory()->create([
            'family_id' => $user->family_id,
            'reported_by' => $user->id,
            'guest_name' => 'Tamu Halaman',
        ]);

        $this->actingAs($user)->get(route('tamu.index'))->assertOk()->assertSee('Tamu Halaman');
        $this->actingAs($user)->get(route('tamu.create'))->assertOk()->assertSee('Lapor Tamu');
        $this->actingAs($user)->get(route('tamu.show', $report))->assertOk()->assertSee('Tamu Halaman');

        $this->actingAs($pengurus)->get(route('admin.tamu.index'))->assertOk()->assertSee('Tamu Halaman');
        $this->actingAs($pengurus)->get(route('admin.tamu.show', $report))->assertOk()->assertSee('Tamu Halaman');
    }

    public function test_pengurus_can_export_guest_reports_as_csv(): void
    {
        $pengurus = User::factory()->pengurus()->create();
        GuestReport::factory()->create(['guest_name' => 'Tamu Ekspor']);

        $response = $this->actingAs($pengurus)->get(route('admin.tamu.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Nama Tamu', $response->streamedContent());
        $this->assertStringContainsString('Tamu Ekspor', $response->streamedContent());
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        $visitAt = now()->addDay()->setMinute(0)->setSecond(0);

        return array_merge([
            'guest_name' => 'Budi Santoso',
            'guest_phone' => '6281234567890',
            'guest_count' => 2,
            'guest_address' => 'Jl. Mawar No. 10',
            'purpose' => 'Silaturahmi keluarga',
            'visit_at' => $visitAt->format('Y-m-d H:i:s'),
            'leave_at' => $visitAt->copy()->addHours(2)->format('Y-m-d H:i:s'),
            'vehicle_plate' => 'B 1234 XYZ',
            'notes' => 'Membawa anak.',
        ], $overrides);
    }
}
