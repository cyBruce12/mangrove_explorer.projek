<?php

use App\Modules\Auth\Controllers\MeController;
use App\Modules\Auth\Controllers\RegisterVisitorController;
use App\Modules\Auth\Controllers\ConsentController;
use Illuminate\Support\Facades\Route;

// Rute Public (Guest) dengan rate limit anti-spam registrasi
Route::post('/auth/register', RegisterVisitorController::class)
    ->middleware('throttle:visitor-register');

// Rute Terproteksi (Visitor)
Route::middleware(['auth:sanctum', 'throttle:public-api'])->group(function () {
    Route::get('/me', [MeController::class, 'show']);
    
    // Rute Consent
    Route::get('/me/consents', [ConsentController::class, 'index']);
    Route::post('/me/consents', [ConsentController::class, 'store']);
});