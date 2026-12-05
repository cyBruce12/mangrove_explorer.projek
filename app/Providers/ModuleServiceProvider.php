<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Daftar modul yang aktif.
     * Tambahkan modul baru ke array ini saat sudah siap.
     */
    protected array $modules = [
        'Auth',
        'Visit',
        'Package',
        'RoutePoi',
        'Tracking',
        'Alert',
        'Ai',
        'Gamification',
        'Research',
        'Admin',
    ];

    public function boot(): void
    {
        $this->registerModuleRoutes();
    }

    protected function registerModuleRoutes(): void
    {
        foreach ($this->modules as $module) {
            $routeFile = base_path("app/Modules/{$module}/routes.php");

            if (file_exists($routeFile)) {
                Route::middleware('api')
                    ->prefix('api/v1')
                    ->group($routeFile);
            }
        }
    }
}