<?php

use App\Http\Controllers\PublicVerifyController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/verify/{token}', [PublicVerifyController::class, 'api'])->name('api.verify');
});
