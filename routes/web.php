<?php

use App\Http\Controllers\PublicVerifyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'SRT Digital API',
    ]);
});

Route::get('/verify/{token}', [PublicVerifyController::class, 'show'])->name('verify.letter');
