<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Visit\Controllers\{
    CheckInController,
    VisitController,
    CheckpointController,
    SyncController,
    SosController
};

Route::middleware(['auth:sanctum', 'throttle:visitor-write'])->group(function () {
    // Check-in
    Route::post('/visits/check-in', CheckInController::class);
    
    // Lifecycle Kunjungan
    Route::get('/visits/current', [VisitController::class, 'current']);
    Route::post('/visits/next-route', [VisitController::class, 'nextRoute']);
    Route::post('/visits/{uuid}/start', [VisitController::class, 'start']);
    Route::post('/visits/{uuid}/checkout', [VisitController::class, 'checkout']);
    
    // Checkpoint QR
    Route::post('/checkpoints/scan', CheckpointController::class);
    
    // Sync offline
    Route::post('/sync', SyncController::class);
    
    // SOS
    Route::post('/sos', [SosController::class, 'store']);
    Route::get('/sos/active', [SosController::class, 'active']);
    Route::get('/sos/{id}', [SosController::class, 'show']);
    Route::post('/sos/{id}/cancel', [SosController::class, 'cancel']);
});