<?php

use App\Http\Controllers\Api\V1 as Api;
use App\Http\Controllers\PublicVerifyController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/verify/{token}', [PublicVerifyController::class, 'api'])->name('api.verify');

    Route::post('/auth/login', [Api\AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/auth/register', [Api\AuthController::class, 'register'])->middleware('throttle:10,1');

    Route::middleware(['auth:sanctum', 'active'])->group(function () {
        Route::post('/auth/logout', [Api\AuthController::class, 'logout']);
        Route::get('/me', [Api\AuthController::class, 'me']);
        Route::get('/meta', Api\MetaController::class);

        Route::get('/verification', [Api\VerificationController::class, 'show']);
        Route::post('/verification', [Api\VerificationController::class, 'store'])->middleware('throttle:20,1');

        Route::middleware('verified')->group(function () {
            Route::get('/dashboard', Api\Warga\DashboardController::class);
            Route::get('/family', [Api\Warga\FamilyController::class, 'show']);
            Route::get('/data-updates/{perubahan}/document', [Api\Warga\DataUpdateController::class, 'document']);

            Route::get('/letters', [Api\Warga\LetterController::class, 'index']);
            Route::post('/letters', [Api\Warga\LetterController::class, 'store'])->middleware('throttle:20,1');
            Route::get('/letters/{surat}', [Api\Warga\LetterController::class, 'show']);
            Route::get('/letters/{surat}/pdf', [Api\Warga\LetterController::class, 'download']);
            Route::get('/letters/{surat}/attachment', [Api\Warga\LetterController::class, 'attachment']);

            Route::get('/complaints', [Api\Warga\ComplaintController::class, 'index']);
            Route::post('/complaints', [Api\Warga\ComplaintController::class, 'store'])->middleware('throttle:20,1');
            Route::get('/complaints/{pengaduan}', [Api\Warga\ComplaintController::class, 'show']);
            Route::get('/complaints/{pengaduan}/photo', [Api\Warga\ComplaintController::class, 'photo']);

            Route::get('/guests', [Api\Warga\GuestController::class, 'index']);
            Route::post('/guests', [Api\Warga\GuestController::class, 'store'])->middleware('throttle:20,1');
            Route::post('/guests/{tamu}/cancel', [Api\Warga\GuestController::class, 'cancel']);

            Route::get('/dues', [Api\Warga\DuesController::class, 'index']);
            Route::get('/dues/{tagihan}', [Api\Warga\DuesController::class, 'show']);
            Route::post('/dues/{tagihan}/pay', [Api\Warga\DuesController::class, 'pay'])->middleware('throttle:20,1');
            Route::get('/dues/payments/{pembayaran}/proof', [Api\Warga\DuesController::class, 'proof']);

            Route::get('/announcements', [Api\Warga\AnnouncementController::class, 'index']);
            Route::get('/events', [Api\Warga\EventController::class, 'index']);

            Route::prefix('admin')->middleware('role:pengurus')->group(function () {
                Route::get('/dashboard', Api\Admin\DashboardController::class);
                Route::get('/queue', Api\Admin\QueueController::class);

                Route::get('/verifications/{verification}', [Api\Admin\VerificationController::class, 'show']);
                Route::post('/verifications/{verification}/approve', [Api\Admin\VerificationController::class, 'approve']);
                Route::post('/verifications/{verification}/reject', [Api\Admin\VerificationController::class, 'reject']);
                Route::get('/verifications/{verification}/file/{type}', [Api\Admin\VerificationController::class, 'file'])->whereIn('type', ['kk', 'ktp']);

                Route::get('/data-updates/{perubahan}/document', [Api\Admin\DataUpdateController::class, 'document']);

                Route::get('/letters/{surat}', [Api\Admin\LetterController::class, 'show']);
                Route::post('/letters/{surat}/process', [Api\Admin\LetterController::class, 'process']);
                Route::post('/letters/{surat}/approve', [Api\Admin\LetterController::class, 'approve']);
                Route::post('/letters/{surat}/reject', [Api\Admin\LetterController::class, 'reject']);
                Route::get('/letters/{surat}/pdf', [Api\Admin\LetterController::class, 'download']);
                Route::get('/letters/{surat}/attachment', [Api\Admin\LetterController::class, 'attachment']);

                Route::get('/complaints/{pengaduan}', [Api\Admin\ComplaintController::class, 'show']);
                Route::post('/complaints/{pengaduan}/status', [Api\Admin\ComplaintController::class, 'updateStatus']);
                Route::get('/complaints/{pengaduan}/photo', [Api\Admin\ComplaintController::class, 'photo']);

                Route::get('/dues/payments/{pembayaran}', [Api\Admin\DuesPaymentController::class, 'show']);
                Route::post('/dues/payments/{pembayaran}/verify', [Api\Admin\DuesPaymentController::class, 'verify']);
                Route::post('/dues/payments/{pembayaran}/reject', [Api\Admin\DuesPaymentController::class, 'reject']);
                Route::get('/dues/payments/{pembayaran}/proof', [Api\Admin\DuesPaymentController::class, 'proof']);

                Route::get('/families', [Api\Admin\FamilyController::class, 'index']);
                Route::get('/families/{family}', [Api\Admin\FamilyController::class, 'show']);
                Route::get('/analytics', Api\Admin\AnalyticsController::class);
                Route::get('/activity', [Api\Admin\ActivityController::class, 'index']);
                Route::get('/announcements', [Api\Admin\AnnouncementController::class, 'index']);
                Route::post('/announcements', [Api\Admin\AnnouncementController::class, 'store']);
            });
        });
    });
});
