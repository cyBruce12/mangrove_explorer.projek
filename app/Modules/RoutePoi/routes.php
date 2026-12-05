<?php

use App\Modules\RoutePoi\Controllers\PublicRouteController;
use App\Modules\RoutePoi\Controllers\RoutePackageController;
use App\Modules\RoutePoi\Controllers\PoiController;
use Illuminate\Support\Facades\Route;

// Rute Publik (Guest & Visitor) dengan rate limiter anti-DDoS
Route::middleware(['throttle:public-api'])->group(function () {
    Route::get('/public/routes', [PublicRouteController::class, 'index']);
    Route::get('/public/pois/{id}', [PoiController::class, 'show']);
});

// Rute yang membutuhkan login
Route::middleware(['auth:sanctum', 'throttle:public-api'])->group(function () {
    Route::get('/routes', [PublicRouteController::class, 'index']);
    Route::get('/routes/{id}', [PublicRouteController::class, 'show']);
    Route::get('/routes/{id}/package', [RoutePackageController::class, 'show']);
});