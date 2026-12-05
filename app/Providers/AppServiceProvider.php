<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;

// Import Model & Policy
use App\Models\VisitSession;
use App\Models\Route;
use App\Models\Poi;
use App\Models\SosEvent;
use App\Models\User;
use App\Policies\VisitSessionPolicy;
use App\Policies\RoutePolicy;
use App\Policies\PoiPolicy;
use App\Policies\SosEventPolicy;

// Import Event & Listener
use App\Events\SosTriggered;
use App\Events\LocationUpdated;
use App\Listeners\SendSosNotifications;
use App\Listeners\BroadcastLocation;

// Import Observer
use App\Observers\AuditObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Daftarkan Policies (Otorisasi)
        Gate::policy(VisitSession::class, VisitSessionPolicy::class);
        Gate::policy(Route::class, RoutePolicy::class);
        Gate::policy(Poi::class, PoiPolicy::class);
        Gate::policy(SosEvent::class, SosEventPolicy::class);

        // 2. Daftarkan Listeners (Event Listener)
        Event::listen(
            SosTriggered::class,
            SendSosNotifications::class,
        );

        Event::listen(
            LocationUpdated::class,
            BroadcastLocation::class,
        );

        // 3. Daftarkan Observers (Audit Log Otomatis) <-- INI YANG KURANG
        Route::observe(AuditObserver::class);
        Poi::observe(AuditObserver::class);
        User::observe(AuditObserver::class);

        // 4. Rate Limiting (Anti-Brute-Force & Anti-DDoS Application Layer)
        RateLimiter::for('admin-login', function (Request $request) {
            $loginKey = strtolower(trim((string) ($request->input('login') ?? $request->input('email') ?? 'guest')));
            return [
                Limit::perMinute(6)->by($loginKey . '|' . $request->ip()),
                Limit::perMinute(20)->by('ip:' . $request->ip()),
            ];
        });

        RateLimiter::for('admin-recovery', function (Request $request) {
            $email = strtolower(trim((string) $request->input('email', 'guest')));
            return Limit::perMinutes(5, 3)->by($email . '|' . $request->ip());
        });

        RateLimiter::for('admin-export', function (Request $request) {
            return Limit::perMinute(12)->by((string) ($request->user()?->id ?: $request->ip()));
        });

        RateLimiter::for('visitor-register', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('visitor-write', function (Request $request) {
            return Limit::perMinute(90)->by((string) ($request->user()?->id ?: $request->ip()));
        });

        RateLimiter::for('ai-chat', function (Request $request) {
            return Limit::perMinute(15)->by((string) ($request->user()?->id ?: $request->ip()));
        });

        RateLimiter::for('public-api', function (Request $request) {
            return Limit::perMinute(120)->by($request->ip());
        });
    }
}