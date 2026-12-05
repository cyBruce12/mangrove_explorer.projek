<?php

use App\Modules\Research\Controllers\ResearchVisitController;
use App\Modules\Research\Controllers\ExportController;
use App\Modules\Research\Controllers\SensorController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'staff:researcher,admin,super_admin'])->prefix('research')->group(function () {
    // Data Kunjungan
    Route::get('/visits', [ResearchVisitController::class, 'index']);
    Route::get('/spatial/{visitUuid}', [ResearchVisitController::class, 'spatial']);
    
    // Ekspor
    Route::post('/exports', [ExportController::class, 'store']);
    Route::get('/exports/{id}', [ExportController::class, 'show']);

    // Sensor
    Route::get('/sensors/readings', [SensorController::class, 'index']);
    Route::post('/sensors/readings', [SensorController::class, 'store']);
});