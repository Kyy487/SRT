<?php

namespace App\Http\Controllers;

use App\Enums\LetterStatus;
use App\Models\LetterRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PublicVerifyController extends Controller
{
    public function show(string $token): View
    {
        $letter = $this->find($token);

        return view('public.verify', ['letter' => $letter]);
    }

    public function api(string $token): JsonResponse
    {
        $letter = $this->find($token);

        if (! $letter) {
            return response()->json(['valid' => false, 'message' => 'Surat tidak ditemukan.'], 404);
        }

        $subject = $letter->member?->full_name ?? $letter->user->name;

        return response()->json([
            'valid' => true,
            'letter_number' => $letter->letter_number,
            'letter_type' => $letter->letter_type->value,
            'letter_type_label' => $letter->letter_type->label(),
            'subject_name' => $this->mask($subject),
            'issued_at' => $letter->approved_at?->format('Y-m-d'),
            'signer' => [
                'name' => $letter->approver?->name,
                'jabatan' => $letter->approver?->jabatan?->value,
            ],
        ]);
    }

    private function find(string $token): ?LetterRequest
    {
        return LetterRequest::with('member', 'user', 'approver')
            ->where('qr_token', $token)
            ->where('status', LetterStatus::Selesai)
            ->first();
    }

    private function mask(string $name): string
    {
        return collect(explode(' ', $name))->map(function ($part) {
            $first = mb_substr($part, 0, 1);
            $rest = str_repeat('*', max(mb_strlen($part) - 1, 0));

            return $first.$rest;
        })->implode(' ');
    }
}
