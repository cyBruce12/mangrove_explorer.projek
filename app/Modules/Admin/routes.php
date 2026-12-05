<?php

use App\Modules\Admin\Controllers\{
    DashboardController, SettingsController, AuditLogController,
    RouteAdminController, PoiAdminController, GateAdminController,
    QrAdminController, SpeciesAdminController, KnowledgeAdminController,
    VisitAdminController, UserAdminController, StaffAdminController
};
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'staff:admin,super_admin,ranger'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard/summary', [DashboardController::class, 'summary']);
    
    // Audit Log
    Route::get('/audit-logs', [AuditLogController::class, 'index']);
    
    // Settings
    Route::get('/settings', [SettingsController::class, 'index']);
    Route::put('/settings', [SettingsController::class, 'update']);
    
    // Kunjungan (Ranger & Admin)
    Route::get('/visits', [VisitAdminController::class, 'index']);
    Route::get('/visits/{uuid}', [VisitAdminController::class, 'show']);

    // Data Master (Admin & Super Admin)
    Route::middleware('staff:admin,super_admin')->group(function () {
        // Rute
        Route::apiResource('routes', RouteAdminController::class);
        Route::post('/routes/{id}/publish', [RouteAdminController::class, 'publish']);
        
        // POI
        Route::apiResource('pois', PoiAdminController::class);
        Route::post('/pois/{id}/media', [PoiAdminController::class, 'uploadMedia']);
        
        // Gate
        Route::apiResource('gates', GateAdminController::class);
        
        // QR
        Route::get('/qr-codes', [QrAdminController::class, 'index']);
        Route::post('/qr-codes/generate', [QrAdminController::class, 'generate']);
        
        // Species
        Route::apiResource('species', SpeciesAdminController::class);
        
        // Knowledge
        Route::apiResource('knowledge', KnowledgeAdminController::class);

        // Pengguna (User)
        Route::get('/users', [UserAdminController::class, 'index']);
        Route::patch('/users/{id}', [UserAdminController::class, 'update']);
    });

    // Staf (Super Admin saja)
    Route::middleware('staff:super_admin')->group(function () {
        Route::apiResource('staff', StaffAdminController::class);
    });
});