<?php

namespace App\Services;

use App\Enums\LetterStatus;
use App\Models\LetterRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LetterWorkflowService
{
    public function __construct(
        private LetterNumberService $numbers,
        private LetterPdfService $pdf,
        private ActivityLogger $logger,
    ) {}

    public function process(LetterRequest $letter, User $actor): LetterRequest
    {
        $this->guard($letter);

        $letter->update(['status' => LetterStatus::Diproses]);

        $this->logger->log($actor, 'letter.process', $letter, 'Surat ditandai diproses.');

        return $letter;
    }

    public function approve(LetterRequest $letter, User $actor): LetterRequest
    {
        $this->guard($letter);

        DB::transaction(function () use ($letter, $actor) {
            $letter->update([
                'status' => LetterStatus::Selesai,
                'letter_number' => $this->numbers->next($letter->letter_type),
                'qr_token' => Str::random(40),
                'approved_by' => $actor->id,
                'approved_at' => now(),
                'rejection_reason' => null,
            ]);

            $this->logger->log($actor, 'letter.approve', $letter, 'Surat diterbitkan.', [
                'letter_number' => $letter->letter_number,
            ]);
        });

        $path = $this->pdf->generate($letter->fresh());
        $letter->update(['generated_pdf_path' => $path]);

        return $letter->fresh();
    }

    public function reject(LetterRequest $letter, User $actor, string $reason): LetterRequest
    {
        $this->guard($letter);

        $letter->update([
            'status' => LetterStatus::Ditolak,
            'rejection_reason' => $reason,
            'approved_by' => $actor->id,
        ]);

        $this->logger->log($actor, 'letter.reject', $letter, 'Surat ditolak.', [
            'reason' => $reason,
        ]);

        return $letter;
    }

    private function guard(LetterRequest $letter): void
    {
        if ($letter->status->isFinal()) {
            throw ValidationException::withMessages([
                'letter' => 'Surat tidak dapat diproses lagi.',
            ]);
        }
    }
}
