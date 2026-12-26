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
        return DB::transaction(function () use ($letter, $actor) {
            $locked = LetterRequest::whereKey($letter->id)->lockForUpdate()->firstOrFail();
            $this->guard($locked);

            $locked->update(['status' => LetterStatus::Diproses]);

            $this->logger->log($actor, 'letter.process', $locked, 'Surat ditandai diproses.');

            return $locked->fresh();
        });
    }

    public function approve(LetterRequest $letter, User $actor): LetterRequest
    {
        $locked = DB::transaction(function () use ($letter, $actor) {
            $locked = LetterRequest::whereKey($letter->id)->lockForUpdate()->firstOrFail();
            $this->guard($locked);

            $locked->update([
                'status' => LetterStatus::Selesai,
                'letter_number' => $this->numbers->next($locked->letter_type),
                'qr_token' => Str::random(40),
                'approved_by' => $actor->id,
                'approved_at' => now(),
                'rejection_reason' => null,
            ]);

            $this->logger->log($actor, 'letter.approve', $locked, 'Surat diterbitkan.', [
                'letter_number' => $locked->letter_number,
            ]);

            return $locked->fresh();
        });

        $path = $this->pdf->generate($locked);
        $locked->update(['generated_pdf_path' => $path]);

        return $locked->fresh();
    }

    public function reject(LetterRequest $letter, User $actor, string $reason): LetterRequest
    {
        return DB::transaction(function () use ($letter, $actor, $reason) {
            $locked = LetterRequest::whereKey($letter->id)->lockForUpdate()->firstOrFail();
            $this->guard($locked);

            $locked->update([
                'status' => LetterStatus::Ditolak,
                'rejection_reason' => $reason,
                'approved_by' => $actor->id,
            ]);

            $this->logger->log($actor, 'letter.reject', $locked, 'Surat ditolak.', [
                'reason' => $reason,
            ]);

            return $locked->fresh();
        });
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
