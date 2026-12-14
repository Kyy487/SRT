<?php

namespace App\Http\Controllers;

use App\Enums\ChangeType;
use App\Enums\RequestStatus;
use App\Enums\VerificationStatus;
use App\Http\Requests\SubmitVerificationRequest;
use App\Services\ImageUploadService;
use App\Services\VerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function __construct(private VerificationService $verification) {}

    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isApproved()) {
            return redirect()->route($user->isPengurus() ? 'admin.dashboard' : 'dashboard');
        }

        $latest = $user->dataUpdateRequests()
            ->where('change_type', ChangeType::Verifikasi)
            ->latest()
            ->first();

        return view('verification.show', [
            'user' => $user,
            'latest' => $latest,
            'pending' => $latest && $latest->status === RequestStatus::Pending,
            'rejected' => $user->verification_status === VerificationStatus::Rejected,
        ]);
    }

    public function store(SubmitVerificationRequest $request, ImageUploadService $images): RedirectResponse
    {
        $user = $request->user();

        if ($user->verification_status === VerificationStatus::Pending) {
            return back()->withErrors(['verification' => 'Pengajuan verifikasi Anda sedang ditinjau.']);
        }

        if ($user->isApproved()) {
            return redirect()->route('dashboard');
        }

        $kkPath = $images->storeImage($request->file('kk_photo'), "verifications/{$user->id}", 'local', 1600, 82, 'kk_photo');
        $ktpPath = $images->storeImage($request->file('ktp_photo'), "verifications/{$user->id}", 'local', 1600, 82, 'ktp_photo');

        $this->verification->submit($user, [
            'ktp_nik' => $request->string('ktp_nik'),
            'ktp_gender' => $request->input('ktp_gender'),
            'ktp_birth_date' => $request->input('ktp_birth_date'),
            'ktp_relationship' => $request->input('ktp_relationship'),
            'kk_photo_path' => $kkPath,
            'ktp_photo_path' => $ktpPath,
        ], $kkPath, $ktpPath);

        return redirect()->route('verifikasi.show')
            ->with('status', 'Berkas verifikasi terkirim. Menunggu peninjauan pengurus.');
    }
}
