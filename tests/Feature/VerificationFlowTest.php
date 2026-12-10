<?php

namespace Tests\Feature;

use App\Enums\ChangeType;
use App\Enums\RequestStatus;
use App\Enums\VerificationStatus;
use App\Models\DataUpdateRequest;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\User;
use App\Services\VerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class VerificationFlowTest extends TestCase
{
    use RefreshDatabase;

    private function verificationData(string $nik, array $overrides = []): array
    {
        return array_merge([
            'ktp_nik' => $nik,
            'ktp_gender' => 'L',
            'ktp_birth_date' => '1990-05-01',
            'ktp_relationship' => 'anak',
        ], $overrides);
    }

    private function makeVerificationRequest(User $user, array $payload = []): DataUpdateRequest
    {
        return DataUpdateRequest::create([
            'family_id' => $user->family_id,
            'requested_by' => $user->id,
            'change_type' => ChangeType::Verifikasi,
            'payload' => array_merge([
                'nik' => '3273010101010123',
                'gender' => 'L',
                'birth_date' => '1990-05-01',
                'relationship' => 'anak',
            ], $payload),
            'status' => RequestStatus::Pending,
        ]);
    }

    public function test_unverified_user_is_blocked_from_dashboard(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('verifikasi.show'));
    }

    public function test_user_can_submit_verification(): void
    {
        Storage::fake('local');
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->post('/verifikasi', [
            'ktp_nik' => '3273010101010123',
            'ktp_gender' => 'L',
            'ktp_birth_date' => '1990-05-01',
            'ktp_relationship' => 'kepala_keluarga',
            'kk_photo' => UploadedFile::fake()->image('kk.jpg'),
            'ktp_photo' => UploadedFile::fake()->image('ktp.jpg'),
        ]);

        $response->assertRedirect(route('verifikasi.show'));
        $this->assertDatabaseHas('data_update_requests', [
            'requested_by' => $user->id,
            'change_type' => 'verifikasi',
            'status' => 'pending',
        ]);
        $this->assertSame(VerificationStatus::Pending, $user->fresh()->verification_status);
    }

    public function test_pengurus_approval_creates_family_member_and_approves_user(): void
    {
        Storage::fake('local');
        $user = User::factory()->unverified()->create();
        $pengurus = User::factory()->pengurus()->create();

        $this->actingAs($user)->post('/verifikasi', [
            'ktp_nik' => '3273010101010123',
            'ktp_gender' => 'P',
            'ktp_birth_date' => '1990-05-01',
            'ktp_relationship' => 'istri',
            'kk_photo' => UploadedFile::fake()->image('kk.jpg'),
            'ktp_photo' => UploadedFile::fake()->image('ktp.jpg'),
        ]);

        $request = DataUpdateRequest::where('requested_by', $user->id)->firstOrFail();

        app(VerificationService::class)->approve($request, $pengurus);

        $user->refresh();
        $this->assertSame(VerificationStatus::Approved, $user->verification_status);
        $this->assertNotNull($user->member_id);
        $this->assertDatabaseHas('family_members', [
            'id' => $user->member_id,
            'nik' => '3273010101010123',
            'family_id' => $user->family_id,
        ]);
        $this->assertSame(RequestStatus::Approved, $request->fresh()->status);
    }

    public function test_second_account_in_same_family_can_be_approved_as_its_own_member(): void
    {
        $family = Family::factory()->create();
        $head = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101010001',
            'relationship' => 'kepala_keluarga',
        ]);
        User::factory()->create([
            'family_id' => $family->id,
            'member_id' => $head->id,
        ]);
        $user = User::factory()->unverified()->create(['family_id' => $family->id]);
        $pengurus = User::factory()->pengurus()->create();

        $request = $this->makeVerificationRequest($user, [
            'nik' => '3273010101010002',
            'gender' => 'P',
            'birth_date' => '1992-01-01',
            'relationship' => 'istri',
        ]);

        app(VerificationService::class)->approve($request, $pengurus);

        $user->refresh();

        $this->assertSame($family->id, $user->family_id);
        $this->assertNotNull($user->member_id);
        $this->assertNotSame($head->id, $user->member_id);
        $this->assertDatabaseHas('family_members', [
            'id' => $user->member_id,
            'family_id' => $family->id,
            'nik' => '3273010101010002',
        ]);
        $this->assertSame(2, $family->members()->count());
    }

    public function test_submit_rejects_pending_verification_with_same_nik(): void
    {
        $first = User::factory()->unverified()->create();
        $second = User::factory()->unverified()->create();

        app(VerificationService::class)->submit(
            $first,
            $this->verificationData('3273010101010123'),
            'kk-first.jpg',
            'ktp-first.jpg',
        );

        $this->expectException(ValidationException::class);

        app(VerificationService::class)->submit(
            $second,
            $this->verificationData('3273010101010123'),
            'kk-second.jpg',
            'ktp-second.jpg',
        );
    }

    public function test_approve_rejects_nik_that_already_has_account(): void
    {
        $family = Family::factory()->create();
        $member = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101010123',
        ]);
        User::factory()->create([
            'family_id' => $family->id,
            'member_id' => $member->id,
        ]);
        $user = User::factory()->unverified()->create(['family_id' => $family->id]);
        $pengurus = User::factory()->pengurus()->create();

        $request = $this->makeVerificationRequest($user, ['nik' => '3273010101010123']);

        $this->expectException(ValidationException::class);

        app(VerificationService::class)->approve($request, $pengurus);
    }

    public function test_approve_rejects_second_head_of_family(): void
    {
        $family = Family::factory()->create();
        FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101010001',
            'relationship' => 'kepala_keluarga',
        ]);
        $user = User::factory()->unverified()->create(['family_id' => $family->id]);
        $pengurus = User::factory()->pengurus()->create();

        $request = $this->makeVerificationRequest($user, [
            'nik' => '3273010101010002',
            'relationship' => 'kepala_keluarga',
        ]);

        $this->expectException(ValidationException::class);

        app(VerificationService::class)->approve($request, $pengurus);
    }

    public function test_approve_links_existing_family_member_without_account(): void
    {
        $family = Family::factory()->create();
        $member = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101010123',
        ]);
        $user = User::factory()->unverified()->create(['family_id' => $family->id]);
        $pengurus = User::factory()->pengurus()->create();

        $request = $this->makeVerificationRequest($user, ['nik' => '3273010101010123']);

        app(VerificationService::class)->approve($request, $pengurus);

        $user->refresh();

        $this->assertSame($member->id, $user->member_id);
        $this->assertDatabaseCount('family_members', 1);
    }

    public function test_underage_non_married_cannot_be_approved(): void
    {
        $user = User::factory()->unverified()->create();
        $pengurus = User::factory()->pengurus()->create();

        $request = DataUpdateRequest::create([
            'family_id' => $user->family_id,
            'requested_by' => $user->id,
            'change_type' => ChangeType::Verifikasi,
            'payload' => [
                'nik' => '3273010101010999',
                'gender' => 'L',
                'birth_date' => now()->subYears(10)->toDateString(),
                'relationship' => 'anak',
            ],
            'status' => RequestStatus::Pending,
        ]);

        $this->expectException(ValidationException::class);

        app(VerificationService::class)->approve($request, $pengurus);
    }

    public function test_approve_matches_member_by_hash_when_plaintext_nik_differs(): void
    {
        $family = Family::factory()->create();
        $member = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101015555',
            'full_name' => 'Hash User',
            'birth_date' => '1995-05-10',
        ]);
        $user = User::factory()->unverified()->create(['family_id' => $family->id, 'name' => 'Hash User']);
        $pengurus = User::factory()->pengurus()->create();

        $request = $this->makeVerificationRequest($user, [
            'nik' => '3273010101015555',
            'relationship' => $member->relationship->value,
            'gender' => $member->gender->value,
            'birth_date' => '1995-05-10',
        ]);

        FamilyMember::query()->whereKey($member->id)->update(['nik' => '0000000000005555']);

        app(VerificationService::class)->approve($request, $pengurus);

        $this->assertSame($member->id, $user->fresh()->member_id);
    }
}
