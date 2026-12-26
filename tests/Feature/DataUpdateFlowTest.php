<?php

namespace Tests\Feature;

use App\Enums\ChangeType;
use App\Enums\RequestStatus;
use App\Models\DataUpdateRequest;
use App\Models\FamilyMember;
use App\Models\User;
use App\Services\DataUpdateApplyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataUpdateFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_birth_request_approval_creates_member(): void
    {
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();

        $request = DataUpdateRequest::create([
            'family_id' => $user->family_id,
            'requested_by' => $user->id,
            'change_type' => ChangeType::Kelahiran,
            'payload' => [
                'description' => 'Kelahiran anak kedua.',
                'member' => [
                    'nik' => '3273010101010777',
                    'full_name' => 'Bayi Baru',
                    'gender' => 'P',
                    'birth_date' => now()->subMonth()->toDateString(),
                    'relationship' => 'anak',
                ],
            ],
            'status' => RequestStatus::Pending,
        ]);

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
