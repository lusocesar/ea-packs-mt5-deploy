<?php

use App\Http\Controllers\Api\LicenseController;
use Illuminate\Support\Facades\Route;

// License validation endpoints with rate limiting
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/license/validate', [LicenseController::class, 'validate']);
    Route::post('/license/activate', [LicenseController::class, 'activate']);
});

// Admin endpoints require valid API key + rate limiting
Route::middleware(['throttle:5,1', \App\Http\Middleware\VerifyApiKey::class])->group(function () {
    Route::post('/license/revoke/{licenseKey}', [LicenseController::class, 'revoke']);
    Route::get('/license/status/{licenseKey}', [LicenseController::class, 'status']);
});
