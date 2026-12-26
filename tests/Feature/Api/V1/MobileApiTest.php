<?php

namespace Tests\Feature\Api\V1;

use App\Enums\ChangeType;
use App\Enums\LetterStatus;
use App\Enums\RequestStatus;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Models\Complaint;
use App\Models\DataUpdateRequest;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\LetterRequest;
use App\Models\User;
use App\Services\LetterWorkflowService;
use Database\Seeders\DatabaseSeeder;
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
            ->assertJsonPath('public_api.url', 'https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=32.17.07.2008')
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
            ->assertJsonMissingPath('payment.proof_path')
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
            'ktp_gender' => 'L',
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

    public function test_admin_can_fetch_verification_kk_and_ktp_files(): void
    {
        Storage::fake('local');
        $admin = User::factory()->pengurus()->create();
        $warga = User::factory()->unverified()->create();

        $kkPath = UploadedFile::fake()->image('kk.jpg')->store("verifications/{$warga->id}", 'local');
        $ktpPath = UploadedFile::fake()->image('ktp.jpg')->store("verifications/{$warga->id}", 'local');

        $verification = DataUpdateRequest::create([
            'family_id' => $warga->family_id,
            'requested_by' => $warga->id,
            'change_type' => ChangeType::Verifikasi,
            'payload' => [
                'nik' => '3273010101018888',
                'gender' => 'L',
                'birth_date' => '1992-03-10',
                'relationship' => 'kepala_keluarga',
                'kk_photo_path' => $kkPath,
                'ktp_photo_path' => $ktpPath,
            ],
            'supporting_doc_path' => $kkPath,
            'status' => RequestStatus::Pending,
        ]);

        Sanctum::actingAs($admin);

        $this->get('/api/v1/admin/verifications/'.$verification->id.'/file/kk')->assertOk();
        $this->get('/api/v1/admin/verifications/'.$verification->id.'/file/ktp')->assertOk();
    }

    public function test_api_returns_json_errors_without_accept_header(): void
    {
        $this->get('/api/v1/dashboard')
            ->assertStatus(401)
            ->assertJson(['message' => 'Unauthenticated.']);

        $pending = User::factory()->create(['verification_status' => VerificationStatus::Pending]);
        Sanctum::actingAs($pending);
        $this->get('/api/v1/dashboard')
            ->assertStatus(403)
            ->assertJsonPath('verification_status', 'pending');

        $warga = User::factory()->create(['verification_status' => VerificationStatus::Approved, 'role' => Role::Warga]);
        Sanctum::actingAs($warga);
        $this->get('/api/v1/admin/dashboard')
            ->assertStatus(403)
            ->assertJson(['message' => 'Akses ditolak.']);
    }

    public function test_deactivated_user_token_is_immediately_rejected_with_403(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $token = $user->createToken('mobile')->plainTextToken;

        $user->update(['is_active' => false]);

        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertStatus(403)
            ->assertJson(['message' => 'Akun Anda tidak aktif.']);
    }

    public function test_api_responses_include_security_headers(): void
    {
        $this->getJson('/api/v1/verify/tidak-ada')
            ->assertStatus(404)
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_family_and_member_serialization_hides_sensitive_identity_columns(): void
    {
        $family = Family::factory()->create(['no_kk' => '3273010101014444']);
        $member = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101014445',
        ]);

        $familyArray = $family->fresh()->toArray();
        $memberArray = $member->fresh()->toArray();

        $this->assertArrayNotHasKey('no_kk', $familyArray);
        $this->assertArrayNotHasKey('no_kk_hash', $familyArray);
        $this->assertArrayNotHasKey('no_kk_encrypted', $familyArray);

        $this->assertArrayNotHasKey('nik', $memberArray);
        $this->assertArrayNotHasKey('nik_hash', $memberArray);
        $this->assertArrayNotHasKey('nik_encrypted', $memberArray);
    }

    public function test_underage_unmarried_verification_submit_returns_422_and_cleans_up_files(): void
    {
        Storage::fake('local');
        $user = User::factory()->unverified()->create();
        Sanctum::actingAs($user);

        $response = $this->post('/api/v1/verification', [
            'ktp_nik' => '3273010101017777',
            'ktp_gender' => 'L',
            'ktp_birth_date' => now()->subYears(12)->toDateString(),
            'ktp_relationship' => 'anak',
            'kk_photo' => UploadedFile::fake()->image('kk.jpg'),
            'ktp_photo' => UploadedFile::fake()->image('ktp.jpg'),
        ], ['Accept' => 'application/json']);

        $response->assertStatus(422)->assertJsonValidationErrors(['verification']);
        $this->assertDatabaseCount('data_update_requests', 0);
        $this->assertSame([], Storage::disk('local')->allFiles("verifications/{$user->id}"));
    }

    public function test_data_update_document_is_accessible_to_owner_and_pengurus_only(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->pengurus()->create();

        $docPath = UploadedFile::fake()->create('akta.pdf', 50, 'application/pdf')
            ->store("change-requests/{$owner->family_id}", 'local');

        $update = DataUpdateRequest::create([
            'family_id' => $owner->family_id,
            'requested_by' => $owner->id,
            'change_type' => ChangeType::Kelahiran,
            'payload' => ['description' => 'Kelahiran anak'],
            'supporting_doc_path' => $docPath,
            'status' => RequestStatus::Pending,
        ]);

        Sanctum::actingAs($owner);
        $this->get('/api/v1/data-updates/'.$update->id.'/document')->assertOk();

        Sanctum::actingAs($other);
        $this->get('/api/v1/data-updates/'.$update->id.'/document')->assertForbidden();

        Sanctum::actingAs($admin);
        $this->get('/api/v1/admin/data-updates/'.$update->id.'/document')->assertOk();
    }

    public function test_updating_non_identity_fields_preserves_hash_and_encrypted_values(): void
    {
        $family = Family::factory()->create(['no_kk' => '3273010101016666']);
        $member = FamilyMember::factory()->create([
            'family_id' => $family->id,
            'nik' => '3273010101016667',
        ]);

        $originalFamilyHash = $family->no_kk_hash;
        $originalFamilyEncrypted = $family->no_kk_encrypted;
        $originalMemberHash = $member->nik_hash;
        $originalMemberEncrypted = $member->nik_encrypted;

        $family->update(['head_of_family_name' => 'Nama Baru']);
        $member->update(['occupation' => 'Wiraswasta']);

        $family->refresh();
        $member->refresh();

        $this->assertSame($originalFamilyHash, $family->no_kk_hash);
        $this->assertSame($originalFamilyEncrypted, $family->no_kk_encrypted);
        $this->assertSame($originalMemberHash, $member->nik_hash);
        $this->assertSame($originalMemberEncrypted, $member->nik_encrypted);
    }

    public function test_deleting_records_cleans_up_private_files(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $complaintPath = UploadedFile::fake()->image('aduan.jpg')->store("complaints/{$user->family_id}", 'local');
        $complaint = Complaint::factory()->create([
            'family_id' => $user->family_id,
            'reported_by' => $user->id,
            'photo_path' => $complaintPath,
        ]);

        $bill = DuesBill::factory()->create(['family_id' => $user->family_id]);
        $proofPath = UploadedFile::fake()->create('bukti.pdf', 50, 'application/pdf')->store("dues/{$user->family_id}", 'local');
        $payment = DuesPayment::factory()->create([
            'dues_bill_id' => $bill->id,
            'proof_path' => $proofPath,
        ]);

        $complaint->delete();
        $payment->delete();

        Storage::disk('local')->assertMissing($complaintPath);
        Storage::disk('local')->assertMissing($proofPath);
    }

    public function test_admin_families_search_matches_exact_16_digit_no_kk_hash(): void
    {
        $admin = User::factory()->pengurus()->create();
        $target = Family::factory()->create([
            'no_kk' => '3273010101019876',
            'head_of_family_name' => 'Keluarga Target',
        ]);
        Family::factory()->create([
            'no_kk' => '3273010101011111',
            'head_of_family_name' => 'Keluarga Lain',
        ]);

        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/admin/families?q=3273010101019876')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $target->id);
    }

    public function test_database_seeder_syncs_letter_sequence_and_pending_verification_queue(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'ketua@srt.test')->firstOrFail();
        $pendingLetter = LetterRequest::where('status', LetterStatus::MenungguVerifikasi)->firstOrFail();

        $approved = app(LetterWorkflowService::class)->approve($pendingLetter, $admin);
        $this->assertStringStartsWith('002/', $approved->letter_number);

        Sanctum::actingAs($admin);
        $queue = $this->getJson('/api/v1/admin/queue')->assertOk();

        $this->assertGreaterThanOrEqual(1, $queue->json('counts.verifikasi'));
        $this->assertTrue(
            collect($queue->json('data'))->contains(
                fn (array $item): bool => $item['type'] === 'verifikasi' && $item['title'] === 'Calon Warga'
            )
        );
    }
}
