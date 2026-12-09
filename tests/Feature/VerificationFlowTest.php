<?php

namespace Tests\Feature;

use App\Enums\ChangeType;
use App\Enums\RequestStatus;
use App\Enums\VerificationStatus;
use App\Models\DataUpdateRequest;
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
}
