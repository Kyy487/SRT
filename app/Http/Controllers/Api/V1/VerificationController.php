<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ChangeType;
use App\Http\Requests\SubmitVerificationRequest;
use App\Models\DataUpdateRequest;
use App\Services\ImageUploadService;
use App\Services\VerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerificationController extends ApiController
{
    public function show(Request $request): JsonResponse
    {
        $latest = DataUpdateRequest::where('requested_by', $request->user()->id)
            ->where('change_type', ChangeType::Verifikasi)
            ->latest()
            ->first();

        return $this->ok([
            'status' => $request->user()->verification_status->value,
            'status_label' => $request->user()->verification_status->label(),
            'latest' => $latest ? $this->verificationPayload($latest) : null,
        ]);
    }

    public function store(SubmitVerificationRequest $request, VerificationService $service, ImageUploadService $images): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $kkPath = $images->storeImage($request->file('kk_photo'), "verifications/{$user->id}", 'local', 1600, 82, 'kk_photo');
        $ktpPath = null;

        try {
            $ktpPath = $images->storeImage($request->file('ktp_photo'), "verifications/{$user->id}", 'local', 1600, 82, 'ktp_photo');
            $service->submit($user, $data, $kkPath, $ktpPath);
        } catch (\Throwable $e) {
            Storage::disk('local')->delete(array_filter([$kkPath, $ktpPath]));

            throw $e;
        }

        return $this->ok(['message' => 'Pengajuan verifikasi berhasil dikirim.']);
    }
}
