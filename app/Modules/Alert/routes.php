<?php

use App\Modules\Alert\Controllers\AlertController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'staff:ranger,admin,super_admin'])->prefix('admin')->group(function () {
    // Alerts
    Route::get('/alerts', [AlertController::class, 'index']);
    Route::patch('/alerts/{id}', [AlertController::class, 'update']);
    
    // SOS
    Route::get('/sos', [AlertController::class, 'sosIndex']);
    Route::patch('/sos/{id}', [AlertController::class, 'sosUpdate']);
});