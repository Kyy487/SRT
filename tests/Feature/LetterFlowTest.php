<?php

namespace Tests\Feature;

use App\Enums\LetterStatus;
use App\Models\LetterRequest;
use App\Models\User;
use App\Services\LetterWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LetterFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_can_submit_letter_request(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/surat', [
            'letter_type' => 'domisili',
            'purpose_description' => 'Membuka rekening bank.',
            'attachment' => UploadedFile::fake()->create('lampiran.pdf', 100, 'application/pdf'),
        ]);

        $letter = LetterRequest::firstOrFail();
        $response->assertRedirect(route('surat.show', $letter));
        $this->assertSame(LetterStatus::MenungguVerifikasi, $letter->status);
        Storage::disk('local')->assertExists($letter->attachment_path);
    }

    public function test_approval_issues_number_pdf_and_qr_and_public_verify_works(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $pengurus = User::factory()->pengurus()->create();

        $letter = LetterRequest::create([
            'user_id' => $user->id,
            'letter_type' => 'domisili',
            'purpose_description' => 'Membuka rekening bank.',
            'attachment_path' => 'letters/test.pdf',
            'status' => LetterStatus::MenungguVerifikasi,
        ]);

        app(LetterWorkflowService::class)->approve($letter, $pengurus);

        $letter->refresh();
        $this->assertSame(LetterStatus::Selesai, $letter->status);
        $this->assertMatchesRegularExpression('#^\d{3}/RT01-RW10/[IVX]+/\d{4}$#', $letter->letter_number);
        $this->assertSame(40, strlen($letter->qr_token));
        $this->assertNotNull($letter->generated_pdf_path);
        Storage::disk('local')->assertExists($letter->generated_pdf_path);

        $this->get(route('verify.letter', $letter->qr_token))->assertOk()->assertSee($letter->letter_number);

        $this->getJson(route('api.verify', $letter->qr_token))
            ->assertOk()
            ->assertJson(['valid' => true, 'letter_number' => $letter->letter_number]);
    }

    public function test_unknown_token_returns_not_found(): void
    {
        $this->getJson('/api/v1/verify/token-tidak-ada')
            ->assertStatus(404)
            ->assertJson(['valid' => false]);
    }
}
