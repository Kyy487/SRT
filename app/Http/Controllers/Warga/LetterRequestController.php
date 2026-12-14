<?php

namespace App\Http\Controllers\Warga;

use App\Enums\LetterStatus;
use App\Enums\LetterType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLetterRequest;
use App\Models\LetterRequest;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LetterRequestController extends Controller
{
    public function index(Request $request): View
    {
        $letters = $request->user()->letterRequests()->latest()->paginate(15);

        return view('warga.surat.index', compact('letters'));
    }

    public function create(Request $request): View
    {
        return view('warga.surat.create', [
            'letterTypes' => LetterType::options(),
            'members' => $request->user()->family->members()->orderBy('full_name')->get(),
        ]);
    }

    public function store(StoreLetterRequest $request, ImageUploadService $images): RedirectResponse
    {
        $user = $request->user();
        $attachment = $images->storeImageOrFile($request->file('attachment'), "letters/{$user->id}", 'local', 'attachment');

        $letter = LetterRequest::create([
            'user_id' => $user->id,
            'family_member_id' => $request->input('family_member_id'),
            'letter_type' => LetterType::from($request->input('letter_type')),
            'purpose_description' => $request->string('purpose_description'),
            'attachment_path' => $attachment,
            'status' => LetterStatus::MenungguVerifikasi,
        ]);

        return redirect()->route('surat.show', $letter)
            ->with('status', 'Permohonan surat terkirim. Menunggu verifikasi pengurus.');
    }

    public function show(Request $request, LetterRequest $surat): View
    {
        Gate::authorize('view', $surat);
        $surat->load('member', 'approver');

        return view('warga.surat.show', compact('surat'));
    }

    public function download(Request $request, LetterRequest $surat)
    {
        Gate::authorize('view', $surat);

        if (! $surat->generated_pdf_path || ! Storage::disk('local')->exists($surat->generated_pdf_path)) {
            abort(404, 'Berkas surat belum tersedia.');
        }

        return Storage::disk('local')->download(
            $surat->generated_pdf_path,
            'surat-'.$surat->letter_number.'.pdf'
        );
    }
}
