<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\DuesPayment;
use App\Services\DuesPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DuesPaymentController extends ApiController
{
    public function show(DuesPayment $pembayaran): JsonResponse
    {
        $this->authorize('view', $pembayaran);

        return $this->ok(['payment' => $this->paymentPayload($pembayaran)]);
    }

    public function verify(Request $request, DuesPayment $pembayaran, DuesPaymentService $service): JsonResponse
    {
        $this->authorize('verify', $pembayaran);
        $service->verify($pembayaran, $request->user());

        return $this->ok(['payment' => $this->paymentPayload($pembayaran->fresh())]);
    }

    public function reject(Request $request, DuesPayment $pembayaran, DuesPaymentService $service): JsonResponse
    {
        $this->authorize('verify', $pembayaran);
        $data = $request->validate(['admin_notes' => ['required', 'string', 'max:1000']]);
        $service->reject($pembayaran, $request->user(), $data['admin_notes']);

        return $this->ok(['payment' => $this->paymentPayload($pembayaran->fresh())]);
    }

    public function proof(DuesPayment $pembayaran)
    {
        $this->authorize('view', $pembayaran);
        abort_unless($pembayaran->proof_path, 404);

        return $this->fileResponse($pembayaran->proof_path);
    }
}
