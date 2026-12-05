<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Ai\Controllers\ChatController;
use App\Modules\Ai\Controllers\ScanController;
use App\Modules\Admin\Controllers\SosController;

Route::prefix('v1')->group(function () {
    // Modul yang SUDAH SELESAI
    require base_path('app/Modules/Auth/routes.php');
    require base_path('app/Modules/Visit/routes.php');
    require base_path('app/Modules/Tracking/routes.php');
    require base_path('app/Modules/Alert/routes.php');
    
    // 🛠️ AKTIFKAN MODUL ROUTEPOI (Jangan di-comment)
    require base_path('app/Modules/RoutePoi/routes.php');

    // Route AI (dilindungi autentikasi & rate limit anti-flood)
    Route::post('/chat', ChatController::class)
        ->middleware(['auth:sanctum', 'throttle:ai-chat']);
    
    Route::middleware(['auth:sanctum', 'staff:admin,super_admin,ranger', 'throttle:public-api'])->prefix('admin')->group(function () {
        Route::get('/sos', [SosController::class, 'index']);
        Route::patch('/sos/{id}', [SosController::class, 'update']);
    });

    // --- MODUL YANG BELUM DIBUAT ---
    // require base_path('app/Modules/Gamification/routes.php');
    // require base_path('app/Modules/Research/routes.php');
    // require base_path('app/Modules/Package/routes.php');
    // require base_path('app/Modules/Admin/routes.php');
});