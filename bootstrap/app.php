<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
        // Blok 'then' sudah DIHAPUS karena routing ditangani ModuleServiceProvider
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Percayai semua proxy (Wajib agar HTTPS, Host & IP dari Ngrok terbaca sempurna)
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'device.token' => \App\Http\Middleware\AuthenticateDeviceToken::class,
            'staff'        => \App\Http\Middleware\EnsureStaffRole::class,
            'consent'      => \App\Http\Middleware\EnsureConsentGranted::class,
            'two_factor'   => \App\Http\Middleware\EnsureTwoFactorEnabled::class,
        ]);

        // Tambahkan SecurityHeaders secara global untuk web dan api
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Mengembalikan JSON untuk semua request API
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();