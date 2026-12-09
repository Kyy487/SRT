<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ComplaintCategory;
use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateComplaintStatusRequest;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __construct(private ComplaintService $service) {}

    public function index(Request $request): View
    {
        Gate::authorize('manage', Complaint::class);
        $status = $request->string('status')->toString();
        $category = $request->string('category')->toString();

        $complaints = Complaint::with('reporter', 'family')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($category, fn ($query) => $query->where('category', $category))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pengaduan.index', [
            'complaints' => $complaints,
            'status' => $status,
            'category' => $category,
            'statusOptions' => ComplaintStatus::options(),
            'categoryOptions' => ComplaintCategory::options(),
        ]);
    }

    public function show(Complaint $pengaduan): View
    {
        Gate::authorize('manage', Complaint::class);
        $pengaduan->load('updates.actor', 'reporter.family', 'family');

        return view('admin.pengaduan.show', [
            'pengaduan' => $pengaduan,
            'actionOptions' => collect($pengaduan->status->transitions())
                ->mapWithKeys(fn (ComplaintStatus $status) => [$status->value => $status->label()])
                ->all(),
        ]);
    }

    public function updateStatus(UpdateComplaintStatusRequest $request, Complaint $pengaduan): RedirectResponse
    {
        Gate::authorize('manage', Complaint::class);
        $data = $request->validated();

        $this->service->transition(
            $pengaduan,
            $request->user(),
            ComplaintStatus::from($data['status']),
            $data['note'] ?? null,
        );

        return back()->with('status', 'Status pengaduan diperbarui.');
    }

    public function photo(Complaint $pengaduan)
    {
        Gate::authorize('view', $pengaduan);

        if (! $pengaduan->photo_path || ! Storage::disk('local')->exists($pengaduan->photo_path)) {
            abort(404, 'Foto pengaduan tidak ditemukan.');
        }

        return Storage::disk('local')->response($pengaduan->photo_path);
    }
}
