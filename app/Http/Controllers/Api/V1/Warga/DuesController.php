<?php

namespace App\Http\Controllers\Api\V1\Warga;

use App\Enums\DuesBillStatus;
use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\StoreDuesPaymentRequest;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Services\DuesPaymentService;
use App\Services\ImageUploadService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DuesController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = DuesBill::where('family_id', $request->user()->family_id)
            ->with(['pendingPayment', 'family'])
            ->latest('period_start')
            ->latest('id');

        $filter = $request->string('filter')->toString();
        if ($filter === 'outstanding') {
            $query->where('status', '!=', DuesBillStatus::Lunas);
        } elseif ($filter === 'lunas') {
            $query->where('status', DuesBillStatus::Lunas);
        } elseif ($filter === 'sebagian') {
            $query->where('status', DuesBillStatus::Sebagian);
        } elseif ($filter === 'belum_bayar') {
            $query->where('status', DuesBillStatus::BelumBayar);
        }

        $bills = $query->paginate($this->pagination($request));
        $outstanding = (int) DuesBill::where('family_id', $request->user()->family_id)
            ->where('status', '!=', DuesBillStatus::Lunas)
            ->selectRaw('COALESCE(SUM(amount - paid_amount), 0) as total')
            ->value('total');

        $response = $this->paginated($bills, fn (DuesBill $bill) => $this->billPayload($bill));
        $data = $response->getData(true);
        $data['outstanding_total'] = $outstanding;

        return response()->json($data);
    }

    public function show(Request $request, DuesBill $tagihan): JsonResponse
    {
        $this->authorize('view', $tagihan);

        return $this->ok(['bill' => $this->billPayload($tagihan, true)]);
    }

    public function pay(StoreDuesPaymentRequest $request, DuesBill $tagihan, DuesPaymentService $service, ImageUploadService $images): JsonResponse
    {
        $this->authorize('pay', $tagihan);

        $proofPath = $images->storeImageOrFile($request->file('proof'), "dues/{$tagihan->family_id}", 'local', 'proof');

        try {
            $service->submit($tagihan, $request->user(), (int) $request->paid_amount, CarbonImmutable::parse($request->paid_at), $proofPath);
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($proofPath);

            throw $e;
        }

        return $this->ok(['bill' => $this->billPayload($tagihan->fresh(['payments.verifier', 'pendingPayment', 'family']), true)]);
    }

    public function proof(Request $request, DuesPayment $pembayaran)
    {
        $pembayaran->loadMissing('bill');
        $this->authorize('view', $pembayaran);
        abort_unless($pembayaran->proof_path, 404);

        return $this->fileResponse($pembayaran->proof_path);
    }
}
