<?php

namespace Tests\Feature;

use App\Enums\ChangeType;
use App\Enums\RequestStatus;
use App\Models\DataUpdateRequest;
use App\Models\FamilyMember;
use App\Models\User;
use App\Services\DataUpdateApplyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DataUpdateFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_can_submit_birth_and_pengurus_approval_creates_member(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();

        $response = $this->actingAs($user)->post('/keluarga/perubahan', [
            'change_type' => 'kelahiran',
            'description' => 'Kelahiran anak kedua.',
            'supporting_doc' => UploadedFile::fake()->create('akta.pdf', 100, 'application/pdf'),
            'member' => [
                'nik' => '3273010101010777',
                'full_name' => 'Bayi Baru',
                'gender' => 'P',
                'birth_date' => now()->subMonth()->toDateString(),
                'relationship' => 'anak',
            ],
        ]);

        $response->assertRedirect(route('perubahan.index'));

        $request = DataUpdateRequest::firstOrFail();
        $this->assertSame(RequestStatus::Pending, $request->status);

        app(DataUpdateApplyService::class)->apply($request, $pengurus);

        $this->assertSame(RequestStatus::Approved, $request->fresh()->status);
        $this->assertTrue(
            FamilyMember::where('nik', '3273010101010777')->where('family_id', $user->family_id)->exists()
        );
    }

    public function test_death_request_marks_member_not_alive(): void
    {
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();

        $member = FamilyMember::factory()->create(['family_id' => $user->family_id, 'is_alive' => true]);

        $request = DataUpdateRequest::create([
            'family_id' => $user->family_id,
            'requested_by' => $user->id,
            'change_type' => ChangeType::Kematian,
            'payload' => ['description' => 'Meninggal dunia', 'member_id' => $member->id],
            'status' => RequestStatus::Pending,
        ]);

        app(DataUpdateApplyService::class)->apply($request, $pengurus);

        $this->assertFalse($member->fresh()->is_alive);
    }
}
