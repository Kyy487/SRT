<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicVerifyController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\Warga;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    if (! $user->isApproved()) {
        return redirect()->route('verifikasi.show');
    }

    return redirect()->route($user->isPengurus() ? 'admin.dashboard' : 'dashboard');
});

Route::get('/verify/{token}', [PublicVerifyController::class, 'show'])->name('verify.letter');

Route::middleware('auth')->group(function () {
    Route::get('/verifikasi', [VerificationController::class, 'show'])->name('verifikasi.show');
    Route::post('/verifikasi', [VerificationController::class, 'store'])->name('verifikasi.store');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', Warga\DashboardController::class)->name('dashboard');
    Route::get('/keluarga', [Warga\FamilyController::class, 'show'])->name('keluarga.show');

    Route::get('/keluarga/perubahan', [Warga\DataUpdateRequestController::class, 'index'])->name('perubahan.index');
    Route::get('/keluarga/perubahan/create', [Warga\DataUpdateRequestController::class, 'create'])->name('perubahan.create');
    Route::post('/keluarga/perubahan', [Warga\DataUpdateRequestController::class, 'store'])->name('perubahan.store');

    Route::get('/surat', [Warga\LetterRequestController::class, 'index'])->name('surat.index');
    Route::get('/surat/create', [Warga\LetterRequestController::class, 'create'])->name('surat.create');
    Route::post('/surat', [Warga\LetterRequestController::class, 'store'])->name('surat.store');
    Route::get('/surat/{surat}', [Warga\LetterRequestController::class, 'show'])->name('surat.show');
    Route::get('/surat/{surat}/pdf', [Warga\LetterRequestController::class, 'download'])->name('surat.pdf');

    Route::get('/kalender', [Warga\CalendarController::class, 'index'])->name('kalender');
    Route::get('/pengumuman', [Warga\AnnouncementController::class, 'index'])->name('pengumuman.index');

    Route::get('/pengaduan', [Warga\ComplaintController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/create', [Warga\ComplaintController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [Warga\ComplaintController::class, 'store'])->middleware('throttle:20,1')->name('pengaduan.store');
    Route::get('/pengaduan/{pengaduan}', [Warga\ComplaintController::class, 'show'])->name('pengaduan.show');
    Route::get('/pengaduan/{pengaduan}/foto', [Warga\ComplaintController::class, 'photo'])->name('pengaduan.photo');

    Route::get('/tamu', [Warga\GuestReportController::class, 'index'])->name('tamu.index');
    Route::get('/tamu/create', [Warga\GuestReportController::class, 'create'])->name('tamu.create');
    Route::post('/tamu', [Warga\GuestReportController::class, 'store'])->middleware('throttle:20,1')->name('tamu.store');
    Route::get('/tamu/{tamu}', [Warga\GuestReportController::class, 'show'])->name('tamu.show');
    Route::post('/tamu/{tamu}/batal', [Warga\GuestReportController::class, 'cancel'])->name('tamu.cancel');

    Route::get('/iuran', [Warga\DuesController::class, 'index'])->name('iuran.index');
    Route::get('/iuran/pembayaran/{pembayaran}/bukti', [Warga\DuesController::class, 'proof'])->name('iuran.proof');
    Route::get('/iuran/{tagihan}', [Warga\DuesController::class, 'show'])->name('iuran.show');
    Route::post('/iuran/{tagihan}/bayar', [Warga\DuesController::class, 'pay'])->middleware('throttle:20,1')->name('iuran.pay');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'verified', 'role:pengurus'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');
        Route::get('/analitik', Admin\AnalyticsController::class)->name('analitik.index');

        Route::get('/verifikasi', [Admin\VerificationController::class, 'index'])->name('verifikasi.index');
        Route::get('/verifikasi/{verification}', [Admin\VerificationController::class, 'show'])->name('verifikasi.show');
        Route::post('/verifikasi/{verification}/approve', [Admin\VerificationController::class, 'approve'])->name('verifikasi.approve');
        Route::post('/verifikasi/{verification}/reject', [Admin\VerificationController::class, 'reject'])->name('verifikasi.reject');
        Route::get('/verifikasi/{verification}/file/{type}', [Admin\VerificationController::class, 'file'])
            ->whereIn('type', ['kk', 'ktp'])->name('verifikasi.file');

        Route::get('/perubahan', [Admin\DataUpdateController::class, 'index'])->name('perubahan.index');
        Route::post('/perubahan/{perubahan}/approve', [Admin\DataUpdateController::class, 'approve'])->name('perubahan.approve');
        Route::post('/perubahan/{perubahan}/reject', [Admin\DataUpdateController::class, 'reject'])->name('perubahan.reject');

        Route::get('/surat', [Admin\LetterRequestController::class, 'index'])->name('surat.index');
        Route::get('/surat/{surat}', [Admin\LetterRequestController::class, 'show'])->name('surat.show');
        Route::post('/surat/{surat}/process', [Admin\LetterRequestController::class, 'process'])->name('surat.process');
        Route::post('/surat/{surat}/approve', [Admin\LetterRequestController::class, 'approve'])->name('surat.approve');
        Route::post('/surat/{surat}/reject', [Admin\LetterRequestController::class, 'reject'])->name('surat.reject');
        Route::get('/surat/{surat}/pdf', [Admin\LetterRequestController::class, 'download'])->name('surat.pdf');
        Route::get('/surat/{surat}/lampiran', [Admin\LetterRequestController::class, 'attachment'])->name('surat.attachment');

        Route::get('/kependudukan', [Admin\PopulationController::class, 'index'])->name('kependudukan.index');
        Route::get('/kependudukan/export', [Admin\PopulationController::class, 'export'])->name('kependudukan.export');

        Route::get('/pengaduan', [Admin\ComplaintController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [Admin\ComplaintController::class, 'show'])->name('pengaduan.show');
        Route::post('/pengaduan/{pengaduan}/status', [Admin\ComplaintController::class, 'updateStatus'])->name('pengaduan.status');
        Route::get('/pengaduan/{pengaduan}/foto', [Admin\ComplaintController::class, 'photo'])->name('pengaduan.photo');

        Route::get('/tamu', [Admin\GuestReportController::class, 'index'])->name('tamu.index');
        Route::get('/tamu/export', [Admin\GuestReportController::class, 'export'])->name('tamu.export');
        Route::get('/tamu/{tamu}', [Admin\GuestReportController::class, 'show'])->name('tamu.show');
        Route::post('/tamu/{tamu}/status', [Admin\GuestReportController::class, 'updateStatus'])->name('tamu.status');

        Route::get('/iuran', [Admin\DuesController::class, 'index'])->name('iuran.index');
        Route::get('/iuran/generate', [Admin\DuesController::class, 'create'])->name('iuran.create');
        Route::post('/iuran/generate', [Admin\DuesController::class, 'store'])->name('iuran.store');
        Route::get('/iuran/export', [Admin\DuesController::class, 'export'])->name('iuran.export');
        Route::get('/iuran/pembayaran/{pembayaran}/bukti', [Admin\DuesController::class, 'proof'])->name('iuran.proof');
        Route::post('/iuran/pembayaran/{pembayaran}/verify', [Admin\DuesController::class, 'verify'])->name('iuran.verify');
        Route::post('/iuran/pembayaran/{pembayaran}/reject', [Admin\DuesController::class, 'reject'])->name('iuran.reject');
        Route::get('/iuran/{tagihan}', [Admin\DuesController::class, 'show'])->name('iuran.show');

        Route::get('/aktivitas', [Admin\ActivityController::class, 'index'])->name('aktivitas.index');

        Route::resource('/kalender', Admin\EventController::class)->except('show');
        Route::resource('/pengumuman', Admin\AnnouncementController::class)->except('show');
    });

require __DIR__.'/auth.php';
