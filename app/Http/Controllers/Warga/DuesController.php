<?php

namespace App\Http\Controllers\Warga;

use App\Enums\DuesBillStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDuesPaymentRequest;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Services\DuesPaymentService;
use App\Services\ImageUploadService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DuesController extends Controller
{
    public function __construct(private DuesPaymentService $service) {}

    public function index(Request $request): View
    {
        $familyId = $request->user()->family_id;

        $bills = DuesBill::where('family_id', $familyId)
            ->with('pendingPayment')
            ->orderByDesc('period_start')
            ->orderBy('type')
            ->paginate(15);

        $totalOutstanding = (int) DuesBill::where('family_id', $familyId)
            ->where('status', '!=', DuesBillStatus::Lunas)
            ->selectRaw('COALESCE(SUM(amount - paid_amount), 0) as total')
            ->value('total');

        return view('warga.iuran.index', compact('bills', 'totalOutstanding'));
    }

    public function show(Request $request, DuesBill $tagihan): View
    {
        Gate::authorize('view', $tagihan);
        $tagihan->load('payments.verifier');

        return view('warga.iuran.show', [
            'tagihan' => $tagihan,
            'pending' => $tagihan->payments->firstWhere('status', 'pending'),
        ]);
    }

    public function pay(StoreDuesPaymentRequest $request, DuesBill $tagihan, ImageUploadService $images): RedirectResponse
    {
        Gate::authorize('pay', $tagihan);

        $data = $request->validated();
        $proof = $images->storeImageOrFile($request->file('proof'), "dues/{$tagihan->family_id}", 'local', 'proof');

        $this->service->submit(
            $tagihan,
            $request->user(),
            (int) $data['paid_amount'],
            CarbonImmutable::parse($data['paid_at']),
            $proof,
        );

        return redirect()->route('iuran.show', $tagihan)
            ->with('status', 'Bukti pembayaran terkirim. Menunggu verifikasi pengurus.');
    }

    public function proof(Request $request, DuesPayment $pembayaran)
    {
        Gate::authorize('view', $pembayaran);

        if (! Storage::disk('local')->exists($pembayaran->proof_path)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->response($pembayaran->proof_path);
    }
}
