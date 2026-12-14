<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\DataUpdateRequest;
use App\Services\VerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VerificationController extends ApiController
{
    public function show(DataUpdateRequest $verification): JsonResponse
    {
        abort_unless($verification->change_type->value === 'verifikasi', 404);

        return $this->ok(['verification' => $this->verificationPayload($verification)]);
    }

    public function approve(Request $request, DataUpdateRequest $verification, VerificationService $service): JsonResponse
    {
        $service->approve($verification, $request->user());

        return $this->ok(['verification' => $this->verificationPayload($verification->fresh())]);
    }

    public function reject(Request $request, DataUpdateRequest $verification, VerificationService $service): JsonResponse
    {
        $data = $request->validate(['admin_notes' => ['required', 'string', 'max:1000']]);
        $service->reject($verification, $request->user(), $data['admin_notes']);

        return $this->ok(['verification' => $this->verificationPayload($verification->fresh())]);
    }

    public function file(DataUpdateRequest $verification, string $type)
    {
        abort_unless($verification->change_type->value === 'verifikasi', 404);

        $path = $verification->payload[$type.'_photo'] ?? null;
        abort_unless($path, 404);

        return $this->fileResponse($path);
    }
}
