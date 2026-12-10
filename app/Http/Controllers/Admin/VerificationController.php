<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChangeType;
use App\Http\Controllers\Controller;
use App\Models\DataUpdateRequest;
use App\Services\VerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function __construct(private VerificationService $verification) {}

    public function index(): View
    {
        $requests = DataUpdateRequest::with('requester.family')
            ->where('change_type', ChangeType::Verifikasi)
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END")
            ->latest()
            ->paginate(15);

        return view('admin.verifikasi.index', compact('requests'));
    }

    public function show(DataUpdateRequest $verification): View
    {
        $this->ensureVerification($verification);
        $verification->load('requester.family');

        return view('admin.verifikasi.show', ['request' => $verification]);
    }

    public function approve(Request $request, DataUpdateRequest $verification): RedirectResponse
    {
        $this->ensureVerification($verification);
        $this->verification->approve($verification, $request->user());

        return redirect()->route('admin.verifikasi.index')
            ->with('status', 'Verifikasi disetujui. Akun terhubung ke anggota keluarga.');
    }

    public function reject(Request $request, DataUpdateRequest $verification): RedirectResponse
    {
        $this->ensureVerification($verification);
        $data = $request->validate(['admin_notes' => ['required', 'string', 'max:1000']]);

        $this->verification->reject($verification, $request->user(), $data['admin_notes']);

        return redirect()->route('admin.verifikasi.index')
            ->with('status', 'Verifikasi ditolak.');
    }

    public function file(DataUpdateRequest $verification, string $type)
    {
        $this->ensureVerification($verification);

        $path = $type === 'ktp'
            ? ($verification->payload['ktp_photo_path'] ?? null)
            : ($verification->payload['kk_photo_path'] ?? null);

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    private function ensureVerification(DataUpdateRequest $request): void
    {
        abort_unless($request->change_type === ChangeType::Verifikasi, 404);
    }
}
