<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ChangeType;
use App\Http\Requests\SubmitVerificationRequest;
use App\Models\DataUpdateRequest;
use App\Services\ImageUploadService;
use App\Services\VerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
        $data = $request->validated();
        $kkPath = $images->storeImage($request->file('kk_photo'), 'verifications/kk', 'local', 1600, 82, 'kk_photo');
        $ktpPath = $images->storeImage($request->file('ktp_photo'), 'verifications/ktp', 'local', 1600, 82, 'ktp_photo');

        $service->submit($request->user(), $data, $kkPath, $ktpPath);

        return $this->ok(['message' => 'Pengajuan verifikasi berhasil dikirim.']);
    }
}
