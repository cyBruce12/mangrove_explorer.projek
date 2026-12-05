<?php

use App\Modules\Gamification\Controllers\AchievementController;
use Illuminate\Support\Facades\Route;

// Rute Pengunjung
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me/achievements', [AchievementController::class, 'myAchievements']);
});

// Rute Admin
Route::middleware(['auth:sanctum', 'staff:admin,super_admin'])->prefix('admin')->group(function () {
    Route::get('/achievements', [AchievementController::class, 'index']);
    Route::post('/achievements', [AchievementController::class, 'store']);
});