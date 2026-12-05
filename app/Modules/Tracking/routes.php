<?php

use App\Modules\Tracking\Controllers\LiveTrackingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'staff:super_admin,admin,ranger'])->prefix('admin/live')->group(function () {
    Route::get('/visits', [LiveTrackingController::class, 'index']);
    Route::get('/visits/{uuid}/track', [LiveTrackingController::class, 'track']);
    Route::post('/visits/{uuid}/warn', [LiveTrackingController::class, 'warn']);
    Route::post('/visits/{uuid}/force-checkout', [LiveTrackingController::class, 'forceCheckout']);
});