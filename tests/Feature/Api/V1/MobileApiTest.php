<?php

namespace Tests\Feature\Api\V1;

use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\LetterRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MobileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_token_and_user(): void
    {
        $user = User::factory()->create([
            'email' => 'warga-api@srt.test',
            'password' => 'password',
            'role' => Role::Warga,
            'verification_status' => VerificationStatus::Approved,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'warga-api@srt.test',
            'password' => 'password',
            'device_name' => 'test',
        ]);

        $response->assertOk()
            ->assertJsonPath('user.email', $user->email)
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'role', 'verification_status']]);
    }

    public function test_unverified_user_cannot_access_verified_endpoints(): void
    {
        $user = User::factory()->create(['verification_status' => VerificationStatus::Pending]);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/dashboard')->assertStatus(403);
    }

    public function test_warga_cannot_access_admin_endpoints(): void
    {
        $user = User::factory()->create(['verification_status' => VerificationStatus::Approved, 'role' => Role::Warga]);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/admin/dashboard')->assertStatus(403);
    }

    public function test_pengurus_can_fetch_admin_dashboard_and_queue(): void
    {
        $admin = User::factory()->create(['verification_status' => VerificationStatus::Approved, 'role' => Role::Pengurus]);
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/admin/dashboard')->assertOk()->assertJsonStructure(['families', 'citizens', 'pending_verifications']);
        $this->getJson('/api/v1/admin/queue')->assertOk()->assertJsonStructure(['counts', 'data']);
    }

    public function test_warga_can_list_letters_and_view_own_letter(): void
    {
        Storage::fake('local');
        $family = Family::factory()->create();
        $member = FamilyMember::factory()->create(['family_id' => $family->id]);
        $user = User::factory()->create(['family_id' => $family->id, 'member_id' => $member->id, 'verification_status' => VerificationStatus::Approved, 'role' => Role::Warga]);
        $letter = LetterRequest::factory()->create(['user_id' => $user->id, 'family_member_id' => $member->id, 'attachment_path' => UploadedFile::fake()->image('lampiran.jpg')->store('letters/attachments', 'local')]);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/letters')->assertOk()->assertJsonStructure(['data', 'meta' => ['last_page']]);
        $this->getJson('/api/v1/letters/'.$letter->id)->assertOk()->assertJsonPath('letter.id', $letter->id);
    }

    public function test_warga_cannot_view_other_family_bill(): void
    {
        $familyA = Family::factory()->create();
        $familyB = Family::factory()->create();
        $user = User::factory()->create(['family_id' => $familyA->id, 'verification_status' => VerificationStatus::Approved]);
        $bill = DuesBill::factory()->create(['family_id' => $familyB->id]);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/dues/'.$bill->id)->assertStatus(403);
    }

    public function test_admin_queue_uses_mobile_contract_keys(): void
    {
        $admin = User::factory()->create(['verification_status' => VerificationStatus::Approved, 'role' => Role::Pengurus]);
        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/v1/admin/queue');

        $response->assertOk()
            ->assertJsonStructure([
                'counts' => ['verifikasi', 'surat', 'pengaduan', 'iuran'],
                'data',
            ]);
    }

    public function test_meta_returns_public_api_and_calc_constants(): void
    {
        $user = User::factory()->create(['verification_status' => VerificationStatus::Pending]);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/meta')
            ->assertOk()
            ->assertJsonPath('public_api.name', config('srt.public_api.weather_name'))
            ->assertJsonPath('public_api.url', config('srt.public_api.weather_url'))
            ->assertJsonPath('sla.target_days', (int) config('srt.sla.target_days'))
            ->assertJsonStructure([
                'letter_types',
                'complaint_categories',
                'app' => ['name', 'rt', 'rw'],
                'public_api' => ['name', 'url', 'source'],
                'geo' => ['rt_office_lat', 'rt_office_lng'],
                'sla' => ['target_days', 'guest_report_hours'],
            ]);
    }

    public function test_admin_payment_detail_matches_mobile_contract(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['verification_status' => VerificationStatus::Approved, 'role' => Role::Pengurus]);
        $family = Family::factory()->create(['head_of_family_name' => 'Keluarga Tes', 'address_block' => 'Blok Z']);
        $bill = DuesBill::factory()->create(['family_id' => $family->id]);
        $payment = DuesPayment::factory()->create([
            'dues_bill_id' => $bill->id,
            'paid_amount' => 50000,
            'proof_path' => UploadedFile::fake()->image('bukti.jpg')->store('dues/payments', 'local'),
            'admin_notes' => 'catatan',
        ]);
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/admin/dues/payments/'.$payment->id)
            ->assertOk()
            ->assertJsonPath('payment.paid_amount', 50000)
            ->assertJsonPath('payment.amount', 50000)
            ->assertJsonPath('payment.admin_notes', 'catatan')
            ->assertJsonPath('payment.has_proof', true)
            ->assertJsonPath('payment.bill.family.head_of_family_name', 'Keluarga Tes');
    }

    public function test_letter_detail_includes_applicant_for_mobile(): void
    {
        Storage::fake('local');
        $family = Family::factory()->create(['address_block' => 'Blok A / 01']);
        $member = FamilyMember::factory()->create(['family_id' => $family->id]);
        $user = User::factory()->create([
            'family_id' => $family->id,
            'member_id' => $member->id,
            'verification_status' => VerificationStatus::Approved,
            'role' => Role::Warga,
            'name' => 'Warga Uji',
        ]);
        $letter = LetterRequest::factory()->create([
            'user_id' => $user->id,
            'family_member_id' => $member->id,
            'attachment_path' => UploadedFile::fake()->image('lampiran.jpg')->store('letters/attachments', 'local'),
        ]);
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/letters/'.$letter->id)
            ->assertOk()
            ->assertJsonPath('letter.id', $letter->id)
            ->assertJsonPath('letter.applicant.name', 'Warga Uji')
            ->assertJsonPath('letter.applicant.address_block', 'Blok A / 01');
    }

    public function test_warga_can_submit_letter_via_api(): void
    {
        Storage::fake('local');
        $family = Family::factory()->create();
        $member = FamilyMember::factory()->create(['family_id' => $family->id]);
        $user = User::factory()->create(['family_id' => $family->id, 'member_id' => $member->id, 'verification_status' => VerificationStatus::Approved, 'role' => Role::Warga]);
        Sanctum::actingAs($user);

        $response = $this->post('/api/v1/letters', [
            'letter_type' => 'domisili',
            'purpose_description' => 'Keperluan administrasi',
            'attachment' => UploadedFile::fake()->image('lampiran.jpg'),
        ], ['Accept' => 'application/json']);

        $response->assertCreated()->assertJsonPath('letter.status', 'menunggu_verifikasi');
        $this->assertDatabaseCount('letter_requests', 1);
    }

    public function test_letter_upload_heic_returns_attachment_field_error(): void
    {
        Storage::fake('local');
        $family = Family::factory()->create();
        $member = FamilyMember::factory()->create(['family_id' => $family->id]);
        $user = User::factory()->create(['family_id' => $family->id, 'member_id' => $member->id, 'verification_status' => VerificationStatus::Approved, 'role' => Role::Warga]);
        Sanctum::actingAs($user);

        $response = $this->post('/api/v1/letters', [
            'letter_type' => 'domisili',
            'purpose_description' => 'Keperluan administrasi',
            'attachment' => UploadedFile::fake()->create('lampiran.heic', 10, 'image/heic'),
        ], ['Accept' => 'application/json']);

        $response->assertStatus(422)->assertJsonValidationErrors(['attachment']);
    }

    public function test_dues_proof_heic_returns_proof_field_error(): void
    {
        Storage::fake('local');
        $family = Family::factory()->create();
        $user = User::factory()->create(['family_id' => $family->id, 'verification_status' => VerificationStatus::Approved, 'role' => Role::Warga]);
        $bill = DuesBill::factory()->create(['family_id' => $family->id, 'amount' => 50000, 'paid_amount' => 0]);
        Sanctum::actingAs($user);

        $response = $this->post('/api/v1/dues/'.$bill->id.'/pay', [
            'paid_amount' => 50000,
            'paid_at' => now()->toDateString(),
            'proof' => UploadedFile::fake()->create('bukti.heic', 10, 'image/heic'),
        ], ['Accept' => 'application/json']);

        $response->assertStatus(422)->assertJsonValidationErrors(['proof']);
    }

    public function test_verification_upload_heic_returns_photo_field_error(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['verification_status' => VerificationStatus::Unverified, 'role' => Role::Warga]);
        Sanctum::actingAs($user);

        $response = $this->post('/api/v1/verification', [
            'ktp_nik' => '3273010101010001',
            'ktp_gender' => 'laki_laki',
            'ktp_birth_date' => '1990-01-01',
            'ktp_relationship' => 'kepala_keluarga',
            'kk_photo' => UploadedFile::fake()->create('kk.heic', 10, 'image/heic'),
            'ktp_photo' => UploadedFile::fake()->image('ktp.jpg'),
        ], ['Accept' => 'application/json']);

        $response->assertStatus(422)->assertJsonValidationErrors(['kk_photo']);
    }

    public function test_complaint_upload_heic_returns_photo_field_error(): void
    {
        Storage::fake('local');
        $family = Family::factory()->create();
        $user = User::factory()->create(['family_id' => $family->id, 'verification_status' => VerificationStatus::Approved, 'role' => Role::Warga]);
        Sanctum::actingAs($user);

        $response = $this->post('/api/v1/complaints', [
            'category' => 'kebersihan',
            'title' => 'Sampah menumpuk',
            'description' => 'Sampah belum diangkut.',
            'photo' => UploadedFile::fake()->create('foto.heic', 10, 'image/heic'),
        ], ['Accept' => 'application/json']);

        $response->assertStatus(422)->assertJsonValidationErrors(['photo']);
    }
}
