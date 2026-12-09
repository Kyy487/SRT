<?php

namespace Tests\Feature;

use App\Enums\ComplaintStatus;
use App\Models\ActivityLog;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplaintFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_can_create_complaint_without_photo_or_location(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('pengaduan.store'), [
            'category' => 'kebersihan',
            'title' => 'Sampah menumpuk',
            'description' => 'Sampah tidak diangkut tiga hari.',
        ]);

        $complaint = Complaint::firstOrFail();
        $response->assertRedirect(route('pengaduan.show', $complaint));
        $this->assertSame($user->family_id, $complaint->family_id);
        $this->assertSame($user->id, $complaint->reported_by);
        $this->assertSame(ComplaintStatus::Baru, $complaint->status);
        $this->assertCount(1, $complaint->updates);
        $this->assertTrue(ActivityLog::where('action', 'complaint.create')->exists());
    }

    public function test_coordinates_must_be_paired(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('pengaduan.store'), [
            'category' => 'keamanan',
            'title' => 'Lampu mati',
            'description' => 'Gang gelap.',
            'latitude' => -6.9,
        ])->assertSessionHasErrors('latitude');

        $this->assertDatabaseCount('complaints', 0);
    }

    public function test_other_warga_cannot_view_complaint(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $complaint = Complaint::factory()->create([
            'family_id' => $owner->family_id,
            'reported_by' => $owner->id,
        ]);

        $this->actingAs($other)->get(route('pengaduan.show', $complaint))->assertForbidden();
    }

    public function test_pengurus_can_progress_and_finish_complaint(): void
    {
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();
        $complaint = Complaint::factory()->create([
            'family_id' => $user->family_id,
            'reported_by' => $user->id,
            'status' => ComplaintStatus::Baru,
        ]);

        $this->actingAs($pengurus)->post(route('admin.pengaduan.status', $complaint), [
            'status' => 'diproses',
            'note' => 'Sedang dicek petugas.',
        ])->assertRedirect();

        $this->assertSame(ComplaintStatus::Diproses, $complaint->refresh()->status);

        $this->actingAs($pengurus)->post(route('admin.pengaduan.status', $complaint), [
            'status' => 'selesai',
            'note' => 'Sudah ditangani.',
        ])->assertRedirect();

        $this->assertSame(ComplaintStatus::Selesai, $complaint->refresh()->status);
        $this->assertCount(2, $complaint->updates()->get());
        $this->assertTrue(ActivityLog::where('action', 'complaint.status')->exists());
    }

    public function test_invalid_transition_is_rejected(): void
    {
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();
        $complaint = Complaint::factory()->create([
            'family_id' => $user->family_id,
            'reported_by' => $user->id,
            'status' => ComplaintStatus::Baru,
        ]);

        $this->actingAs($pengurus)->post(route('admin.pengaduan.status', $complaint), [
            'status' => 'selesai',
        ])->assertSessionHasErrors('status');

        $this->assertSame(ComplaintStatus::Baru, $complaint->refresh()->status);
    }

    public function test_reject_requires_note(): void
    {
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();
        $complaint = Complaint::factory()->create([
            'family_id' => $user->family_id,
            'reported_by' => $user->id,
            'status' => ComplaintStatus::Baru,
        ]);

        $this->actingAs($pengurus)->post(route('admin.pengaduan.status', $complaint), [
            'status' => 'ditolak',
        ])->assertSessionHasErrors('note');

        $this->assertSame(ComplaintStatus::Baru, $complaint->refresh()->status);

        $this->actingAs($pengurus)->post(route('admin.pengaduan.status', $complaint), [
            'status' => 'ditolak',
            'note' => 'Bukan kewenangan RT.',
        ])->assertRedirect();

        $this->assertSame(ComplaintStatus::Ditolak, $complaint->refresh()->status);
    }
}
