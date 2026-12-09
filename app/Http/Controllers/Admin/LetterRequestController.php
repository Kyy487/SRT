<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LetterRequest;
use App\Services\LetterWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LetterRequestController extends Controller
{
    public function __construct(private LetterWorkflowService $workflow) {}

    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $letters = LetterRequest::with('user.family', 'member')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.surat.index', compact('letters', 'status'));
    }

    public function show(LetterRequest $surat): View
    {
        $surat->load('user.family', 'member', 'approver');

        return view('admin.surat.show', compact('surat'));
    }

    public function process(Request $request, LetterRequest $surat): RedirectResponse
    {
        $this->workflow->process($surat, $request->user());

        return back()->with('status', 'Surat ditandai diproses.');
    }

    public function approve(Request $request, LetterRequest $surat): RedirectResponse
    {
        $this->workflow->approve($surat, $request->user());

        return back()->with('status', 'Surat diterbitkan (nomor + PDF + QR).');
    }

    public function reject(Request $request, LetterRequest $surat): RedirectResponse
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:1000']]);
        $this->workflow->reject($surat, $request->user(), $data['rejection_reason']);

        return back()->with('status', 'Surat ditolak.');
    }

    public function attachment(LetterRequest $surat)
    {
        if (! $surat->attachment_path || ! Storage::disk('local')->exists($surat->attachment_path)) {
            abort(404, 'Lampiran tidak ditemukan.');
        }

        return Storage::disk('local')->response($surat->attachment_path);
    }

    public function download(LetterRequest $surat)
    {
        if (! $surat->generated_pdf_path || ! Storage::disk('local')->exists($surat->generated_pdf_path)) {
            abort(404, 'Berkas surat belum tersedia.');
        }

        return Storage::disk('local')->download(
            $surat->generated_pdf_path,
            'surat-'.$surat->letter_number.'.pdf'
        );
    }
}
