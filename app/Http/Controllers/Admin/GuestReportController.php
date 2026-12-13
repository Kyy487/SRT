<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GuestReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateGuestReportStatusRequest;
use App\Models\GuestReport;
use App\Services\GuestReportExportService;
use App\Services\GuestReportService;
use App\Support\IdentityNumber;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestReportController extends Controller
{
    public function __construct(
        private GuestReportService $service,
        private GuestReportExportService $exportService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('manage', GuestReport::class);

        $status = $request->string('status')->toString();
        $date = $request->string('date')->toString();
        $q = $request->string('q')->toString();

        $reports = $this->filteredQuery($status, $date, $q)
            ->orderByDesc('visit_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tamu.index', [
            'reports' => $reports,
            'status' => $status,
            'date' => $date,
            'q' => $q,
            'statusOptions' => GuestReportStatus::options(),
        ]);
    }

    public function show(GuestReport $tamu): View
    {
        Gate::authorize('manage', GuestReport::class);
        $tamu->load('family', 'reporter');

        return view('admin.tamu.show', [
            'tamu' => $tamu,
            'actionOptions' => collect($tamu->status->transitions())
                ->mapWithKeys(fn (GuestReportStatus $status) => [$status->value => $status->label()])
                ->all(),
        ]);
    }

    public function updateStatus(UpdateGuestReportStatusRequest $request, GuestReport $tamu): RedirectResponse
    {
        Gate::authorize('manage', GuestReport::class);
        $data = $request->validated();

        $this->service->transition(
            $tamu,
            $request->user(),
            GuestReportStatus::from($data['status']),
            $data['note'] ?? null,
        );

        return back()->with('status', 'Status laporan tamu diperbarui.');
    }

    public function export(Request $request): StreamedResponse
    {
        Gate::authorize('manage', GuestReport::class);

        $reports = $this->filteredQuery(
            $request->string('status')->toString(),
            $request->string('date')->toString(),
            $request->string('q')->toString(),
        )->orderBy('visit_at')->get();

        return $this->exportService->csv($reports);
    }

    private function filteredQuery(string $status, string $date, string $q): Builder
    {
        return GuestReport::with('family', 'reporter')
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->when($date, function (Builder $query) use ($date) {
                $day = CarbonImmutable::parse($date);

                $query->whereBetween('visit_at', [$day->startOfDay(), $day->endOfDay()]);
            })
            ->when($q, function (Builder $query) use ($q) {
                $normalized = IdentityNumber::normalize($q);
                $noKkHash = strlen((string) $normalized) === 16 ? IdentityNumber::hash($normalized) : null;
                $query->where(function (Builder $query) use ($q, $noKkHash) {
                    $query->where('guest_name', 'like', "%{$q}%")
                        ->orWhere('guest_phone', 'like', "%{$q}%")
                        ->orWhereHas('family', fn (Builder $query) => $query
                            ->where('head_of_family_name', 'like', "%{$q}%")
                            ->when($noKkHash, fn ($inner) => $inner->orWhere('no_kk_hash', $noKkHash)));
                });
            });
    }
}
