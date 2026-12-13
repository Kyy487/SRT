<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DuesBillStatus;
use App\Enums\DuesFrequency;
use App\Enums\DuesType;
use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateDuesRequest;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Services\DuesBillingService;
use App\Services\DuesExportService;
use App\Services\DuesPaymentService;
use App\Support\IdentityNumber;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DuesController extends Controller
{
    public function __construct(
        private DuesBillingService $billing,
        private DuesPaymentService $payments,
        private DuesExportService $export,
    ) {}

    public function index(Request $request): View
    {
        $query = $this->filteredQuery($request);
        $summary = (clone $query)->selectRaw(
            'COALESCE(SUM(amount), 0) as total, COALESCE(SUM(paid_amount), 0) as paid, COALESCE(SUM(amount - paid_amount), 0) as outstanding, COUNT(*) as bills'
        )->first();

        $bills = $query->with('family', 'pendingPayment')
            ->orderByDesc('period_start')
            ->orderBy('family_id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.iuran.index', [
            'bills' => $bills,
            'summary' => $summary,
            'arrears' => $this->export->arrearsByFamily(),
            'filters' => $request->only(['type', 'frequency', 'status', 'period', 'q']),
            'typeOptions' => DuesType::options(),
            'frequencyOptions' => DuesFrequency::options(),
            'statusOptions' => DuesBillStatus::options(),
        ]);
    }

    public function create(): View
    {
        $defaults = collect(DuesType::cases())
            ->mapWithKeys(fn (DuesType $type) => [
                $type->value => collect(DuesFrequency::cases())
                    ->mapWithKeys(fn (DuesFrequency $frequency) => [$frequency->value => $type->defaultAmount($frequency)])
                    ->all(),
            ])->all();

        return view('admin.iuran.generate', [
            'typeOptions' => DuesType::options(),
            'frequencyOptions' => DuesFrequency::options(),
            'defaults' => $defaults,
        ]);
    }

    public function store(GenerateDuesRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $result = $this->billing->generate(
            DuesType::from($data['type']),
            DuesFrequency::from($data['frequency']),
            CarbonImmutable::parse($data['period_start']),
            isset($data['amount']) ? (int) $data['amount'] : null,
            isset($data['due_date']) ? CarbonImmutable::parse($data['due_date']) : null,
            $request->user(),
        );

        $message = "Tagihan dibuat: {$result['created']}, dilewati: {$result['skipped']}, bentrok: {$result['conflicts']}.";

        return redirect()->route('admin.iuran.index')->with('status', $message);
    }

    public function show(DuesBill $tagihan): View
    {
        Gate::authorize('view', $tagihan);
        $tagihan->load('family', 'payments.verifier');

        return view('admin.iuran.show', compact('tagihan'));
    }

    public function verify(Request $request, DuesPayment $pembayaran): RedirectResponse
    {
        Gate::authorize('verify', $pembayaran);
        $this->payments->verify($pembayaran, $request->user());

        return back()->with('status', 'Pembayaran diverifikasi.');
    }

    public function reject(Request $request, DuesPayment $pembayaran): RedirectResponse
    {
        Gate::authorize('verify', $pembayaran);
        $data = $request->validate(['admin_notes' => ['required', 'string', 'max:1000']]);
        $this->payments->reject($pembayaran, $request->user(), $data['admin_notes']);

        return back()->with('status', 'Pembayaran ditolak.');
    }

    public function proof(DuesPayment $pembayaran)
    {
        Gate::authorize('view', $pembayaran);

        if (! Storage::disk('local')->exists($pembayaran->proof_path)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->response($pembayaran->proof_path);
    }

    public function export(Request $request): StreamedResponse
    {
        $bills = $this->filteredQuery($request)
            ->with('family')
            ->orderBy('period_start')
            ->orderBy('family_id')
            ->get();

        return $this->export->csv($bills);
    }

    private function filteredQuery(Request $request): Builder
    {
        return DuesBill::query()
            ->when($request->string('type')->toString(), fn (Builder $query, string $type) => $query->where('type', $type))
            ->when($request->string('frequency')->toString(), fn (Builder $query, string $frequency) => $query->where('frequency', $frequency))
            ->when($request->string('status')->toString(), fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($request->string('q')->toString(), function (Builder $query, string $term) {
                $normalized = IdentityNumber::normalize($term);
                $noKkHash = strlen((string) $normalized) === 16 ? IdentityNumber::hash($normalized) : null;
                $query->whereHas('family', function (Builder $family) use ($term, $noKkHash) {
                    $family->where('head_of_family_name', 'like', "%{$term}%")
                        ->when($noKkHash, fn ($inner) => $inner->orWhere('no_kk_hash', $noKkHash));
                });
            })
            ->when($request->string('period')->toString(), function (Builder $query, string $period) {
                if (preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $period, $matches)) {
                    $start = CarbonImmutable::create((int) $matches[1], (int) $matches[2], 1)->startOfMonth();
                    $query->whereBetween('period_start', [$start->toDateString(), $start->endOfMonth()->toDateString()]);
                }
            });
    }
}
