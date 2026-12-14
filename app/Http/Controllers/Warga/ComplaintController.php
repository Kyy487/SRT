<?php

namespace App\Http\Controllers\Warga;

use App\Enums\ComplaintCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintRequest;
use App\Models\Complaint;
use App\Services\ComplaintService;
use App\Services\ImageUploadService;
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
        $complaints = Complaint::where('family_id', $request->user()->family_id)
            ->latest()
            ->paginate(15);

        return view('warga.pengaduan.index', compact('complaints'));
    }

    public function create(): View
    {
        return view('warga.pengaduan.create', [
            'categories' => ComplaintCategory::options(),
        ]);
    }

    public function store(StoreComplaintRequest $request, ImageUploadService $images): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $data['photo_path'] = $request->hasFile('photo')
            ? $images->storeImage($request->file('photo'), "complaints/{$user->family_id}", 'local', 1600, 82, 'photo')
            : null;

        $complaint = $this->service->create($user, $data);

        return redirect()->route('pengaduan.show', $complaint)
            ->with('status', 'Pengaduan terkirim. Terima kasih atas laporan Anda.');
    }

    public function show(Request $request, Complaint $pengaduan): View
    {
        Gate::authorize('view', $pengaduan);
        $pengaduan->load('updates.actor', 'reporter');

        return view('warga.pengaduan.show', compact('pengaduan'));
    }

    public function photo(Request $request, Complaint $pengaduan)
    {
        Gate::authorize('view', $pengaduan);

        if (! $pengaduan->photo_path || ! Storage::disk('local')->exists($pengaduan->photo_path)) {
            abort(404, 'Foto pengaduan tidak ditemukan.');
        }

        return Storage::disk('local')->response($pengaduan->photo_path);
    }
}
