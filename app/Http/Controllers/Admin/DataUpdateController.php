<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChangeType;
use App\Http\Controllers\Controller;
use App\Models\DataUpdateRequest;
use App\Services\DataUpdateApplyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DataUpdateController extends Controller
{
    public function __construct(private DataUpdateApplyService $service) {}

    public function index(): View
    {
        $requests = DataUpdateRequest::with('requester.family')
            ->where('change_type', '!=', ChangeType::Verifikasi)
            ->latest()
            ->paginate(15);

        return view('admin.perubahan.index', compact('requests'));
    }

    public function approve(Request $request, DataUpdateRequest $perubahan): RedirectResponse
    {
        $this->ensureMemberChange($perubahan);
        $this->service->apply($perubahan, $request->user());

        return redirect()->route('admin.perubahan.index')
            ->with('status', 'Perubahan data disetujui dan diterapkan.');
    }

    public function reject(Request $request, DataUpdateRequest $perubahan): RedirectResponse
    {
        $this->ensureMemberChange($perubahan);
        $data = $request->validate(['admin_notes' => ['required', 'string', 'max:1000']]);

        $this->service->reject($perubahan, $request->user(), $data['admin_notes']);

        return redirect()->route('admin.perubahan.index')
            ->with('status', 'Perubahan data ditolak.');
    }

    private function ensureMemberChange(DataUpdateRequest $request): void
    {
        abort_if($request->change_type === ChangeType::Verifikasi, 404);
    }
}
