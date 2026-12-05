<?php

use App\Modules\Package\Controllers\PackageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'staff:admin,super_admin'])->group(function () {
    // Endpoint sementara untuk tahap 5
    Route::post('/admin/packages/publish', [PackageController::class, 'publish']);
});