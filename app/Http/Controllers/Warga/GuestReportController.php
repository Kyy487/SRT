<?php

namespace App\Http\Controllers\Warga;

use App\Enums\GuestReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CancelGuestReportRequest;
use App\Http\Requests\StoreGuestReportRequest;
use App\Models\GuestReport;
use App\Services\GuestReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GuestReportController extends Controller
{
    public function __construct(private GuestReportService $service) {}

    public function index(Request $request): View
    {
        $reports = GuestReport::where('family_id', $request->user()->family_id)
            ->latest('visit_at')
            ->paginate(15);

        return view('warga.tamu.index', compact('reports'));
    }

    public function create(): View
    {
        return view('warga.tamu.create');
    }

    public function store(StoreGuestReportRequest $request): RedirectResponse
    {
        $report = $this->service->create($request->user(), $request->validated());

        return redirect()->route('tamu.show', $report)
            ->with('status', 'Laporan tamu terkirim.');
    }

    public function show(GuestReport $tamu): View
    {
        Gate::authorize('view', $tamu);
        $tamu->load('family', 'reporter');

        return view('warga.tamu.show', compact('tamu'));
    }

    public function cancel(CancelGuestReportRequest $request, GuestReport $tamu): RedirectResponse
    {
        Gate::authorize('cancel', $tamu);

        $this->service->transition(
            $tamu,
            $request->user(),
            GuestReportStatus::Dibatalkan,
            $request->validated('note'),
        );

        return back()->with('status', 'Laporan tamu dibatalkan.');
    }
}
