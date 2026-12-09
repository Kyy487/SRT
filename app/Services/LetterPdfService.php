<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\LetterRequest;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class LetterPdfService
{
    public function __construct(private QrCodeService $qr) {}

    public function generate(LetterRequest $letter): string
    {
        $signer = $this->resolveSigner($letter);
        $verifyUrl = route('verify.letter', $letter->qr_token);

        $pdf = Pdf::loadView('pdf.letter', [
            'letter' => $letter->loadMissing('member', 'user.family'),
            'signer' => $signer,
            'qrDataUri' => $this->qr->dataUri($verifyUrl),
            'verifyUrl' => $verifyUrl,
            'srt' => config('srt'),
        ])->setPaper('a4');

        $year = $letter->approved_at?->year ?? now()->year;
        $slug = str_replace(['/', ' '], ['-', '-'], (string) $letter->letter_number);
        $path = "letters/pdf/{$year}/{$slug}.pdf";

        Storage::disk('local')->put($path, $pdf->output());

        return $path;
    }

    private function resolveSigner(LetterRequest $letter): ?User
    {
        if ($letter->approver && $letter->approver->jabatan !== null) {
            return $letter->approver;
        }

        return User::where('role', Role::Pengurus)
            ->whereNotNull('jabatan')
            ->orderByRaw("CASE WHEN jabatan = 'ketua_rt' THEN 0 ELSE 1 END")
            ->first() ?? $letter->approver;
    }
}
