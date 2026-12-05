<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Modules\Admin\Controllers\RouteAdminController;
use App\Modules\Admin\Controllers\VisitAdminController;
use App\Modules\Admin\Controllers\SosAdminController;
use App\Modules\Admin\Controllers\DashboardController;
use App\Modules\Admin\Controllers\AdminAuthController;
use App\Modules\Admin\Controllers\AdminRegisterController;
use App\Modules\Admin\Controllers\GoogleAuthController;
use App\Modules\Admin\Controllers\PasskeyController;
use App\Modules\Admin\Controllers\VisitStatsAdminController;
use App\Modules\Admin\Controllers\AdminManagementController;

// --- Rute Login Admin ---
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:admin-login')
    ->name('login.post');

// --- Rute Google OAuth 2.0 ---
Route::get('/admin/auth/google', [GoogleAuthController::class, 'redirect'])
    ->middleware('throttle:admin-login')
    ->name('admin.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->middleware('throttle:admin-login')
    ->name('admin.google.callback');

// --- Rute Login Passkey Google (WebAuthn) ---
Route::post('/admin/auth/passkey/options', [PasskeyController::class, 'authOptions'])
    ->middleware('throttle:admin-login')
    ->name('admin.passkey.auth.options');
Route::post('/admin/auth/passkey/verify', [PasskeyController::class, 'authVerify'])
    ->middleware('throttle:admin-login')
    ->name('admin.passkey.auth.verify');

// --- Rute Lupa Password Admin ---
Route::get('/admin/forgot-password', [\App\Modules\Admin\Controllers\ForgotPasswordController::class, 'showLinkRequestForm'])->name('admin.password.request');
Route::post('/admin/forgot-password', [\App\Modules\Admin\Controllers\ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->middleware('throttle:admin-recovery')
    ->name('admin.password.email');
Route::get('/admin/reset-password/{token}', [\App\Modules\Admin\Controllers\ForgotPasswordController::class, 'showResetForm'])->name('admin.password.reset');
Route::post('/admin/reset-password', [\App\Modules\Admin\Controllers\ForgotPasswordController::class, 'reset'])
    ->middleware('throttle:admin-recovery')
    ->name('admin.password.update');

// --- Rute Registrasi Admin (Memerlukan aktivasi pengelola jika admin sudah ada) ---
Route::get('/admin/register', fn() => auth()->check() ? redirect()->route('admin.dashboard') : view('admin.auth.register'))->name('admin.register');
Route::post('/admin/register', [AdminRegisterController::class, 'store'])
    ->middleware('throttle:admin-recovery')
    ->name('admin.register.store');

// --- Rute Dasbor Admin (Dilindungi Auth & Verifikasi Role Staf Aktif) ---
Route::middleware(['auth', 'staff:super_admin,admin,ranger'])->prefix('admin')->group(function () {
    // Kelola Passkey Google Admin yang sedang login
    Route::get('/passkeys', [PasskeyController::class, 'index'])->name('admin.passkey.index');
    Route::post('/passkeys/register/options', [PasskeyController::class, 'registerOptions'])->name('admin.passkey.register.options');
    Route::post('/passkeys/register/verify', [PasskeyController::class, 'registerVerify'])->name('admin.passkey.register.verify');
    Route::delete('/passkeys/{id}', [PasskeyController::class, 'destroy'])->name('admin.passkey.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/live-tracking', fn() => view('admin.live-tracking'))->name('admin.live-tracking');
    
    // API QR Gate Masuk Realtime
    Route::get('/gate-qr/current', [DashboardController::class, 'getGateQr'])->name('admin.gate-qr.current');
    Route::post('/gate-qr/generate-new', [DashboardController::class, 'rotateGateQr'])->name('admin.gate-qr.generate');
    Route::get('/gate-qr/check-status', [DashboardController::class, 'checkGateQrStatus'])->name('admin.gate-qr.check');

    // Route Kunjungan
    Route::get('/visits', [VisitAdminController::class, 'indexWeb'])->name('admin.visits');
    Route::get('/visits/{uuid}', [VisitAdminController::class, 'showWeb'])->name('admin.visits.show');

    // Route Statistik & Rekapan Kunjungan
    Route::get('/stats', [VisitStatsAdminController::class, 'indexWeb'])->name('admin.stats');
    Route::get('/stats/export', [VisitStatsAdminController::class, 'export'])
        ->middleware('throttle:admin-export')
        ->name('admin.stats.export');

    // Route Manajemen Admin
    Route::get('/admins', [AdminManagementController::class, 'indexWeb'])->name('admin.admins');
    Route::post('/admins', [AdminManagementController::class, 'storeWeb'])->name('admin.admins.store');
    Route::put('/admins/{id}', [AdminManagementController::class, 'updateWeb'])->name('admin.admins.update');
    Route::patch('/admins/{id}/toggle-status', [AdminManagementController::class, 'toggleStatusWeb'])->name('admin.admins.toggle-status');
    Route::delete('/admins/{id}', [AdminManagementController::class, 'destroyWeb'])->name('admin.admins.destroy');
    
    Route::get('/sos', fn() => view('admin.sos.index'))->name('admin.sos');
    Route::get('/alerts', fn() => view('admin.alerts.index'))->name('admin.alerts');
    
    // Web API untuk Alerts
    Route::get('/api/alerts', function () {
        $alerts = \App\Models\Alert::orderBy('created_at', 'desc')->get();
        return response()->json(['success' => true, 'data' => $alerts]);
    })->name('admin.api.alerts');

    // Web API untuk SOS (session-based auth, tidak perlu token)
    Route::get('/api/sos', function () {
        $sosEvents = \App\Models\SosEvent::with('visitSession.user')
            ->orderBy('triggered_at', 'desc')
            ->get()
            ->map(fn ($s) => [
                'id' => $s->id,
                'visit_uuid' => $s->visitSession?->uuid,
                'user_name' => $s->visitSession?->user?->name ?? 'Pengunjung',
                'status' => $s->status,
                'category' => $s->category,
                'message' => $s->message,
                'lat' => $s->location ? $s->location->latitude : null,
                'lng' => $s->location ? $s->location->longitude : null,
                'triggered_at' => $s->triggered_at?->toIso8601String(),
            ]);
        return response()->json(['success' => true, 'data' => $sosEvents]);
    })->name('admin.api.sos');

    Route::patch('/api/sos/{id}', function (Request $request, $id) {
        $sos = \App\Models\SosEvent::findOrFail($id);
        $action = $request->input('action');
        
        $status = match ($action) {
            'dispatch', 'dispatched' => 'dispatched',
            'resolve', 'resolved' => 'resolved',
            'false_alarm' => 'false_alarm',
            default => 'open',
        };

        $updateData = [
            'status' => $status,
            'handled_by' => auth()->id() ?? $sos->handled_by,
        ];

        if (in_array($status, ['resolved', 'false_alarm'])) {
            $updateData['resolved_at'] = now();
        }

        $sos->update($updateData);

        // Sinkronkan juga ke tabel Alert terkait jika ada
        if ($sos->alert_id) {
            $alertStatus = match ($status) {
                'dispatched' => 'acknowledged',
                'resolved', 'false_alarm' => 'resolved',
                default => 'open',
            };
            
            $alertUpdate = ['status' => $alertStatus];
            if ($alertStatus === 'acknowledged') {
                $alertUpdate['acknowledged_at'] = now();
                $alertUpdate['assigned_to'] = auth()->id() ?? null;
            } elseif ($alertStatus === 'resolved') {
                $alertUpdate['resolved_at'] = now();
                $alertUpdate['resolved_by'] = auth()->id() ?? null;
            }
            \App\Models\Alert::where('id', $sos->alert_id)->update($alertUpdate);
        }

        return response()->json(['success' => true, 'status' => $status]);
    })->name('admin.api.sos.update');
    
    // Route CRUD Rute
    Route::get('/routes', [RouteAdminController::class, 'indexWeb'])->name('admin.routes');
    Route::get('/routes/create', [RouteAdminController::class, 'createWeb'])->name('admin.routes.create');
    Route::post('/routes', [RouteAdminController::class, 'storeWeb'])->name('admin.routes.store');
    Route::get('/routes/{id}/edit', function ($id) {
        $route = \App\Models\Route::findOrFail($id);
        return view('admin.routes.edit', compact('route'));
    })->name('admin.routes.edit');
    Route::put('/routes/{id}', [RouteAdminController::class, 'updateWeb'])->name('admin.routes.update');
    Route::delete('/routes/{id}', [RouteAdminController::class, 'destroy'])->name('admin.routes.destroy');
    
    // Route POI
    Route::get('/pois', [\App\Modules\Admin\Controllers\PoiAdminController::class, 'indexWeb'])->name('admin.pois');
    Route::post('/pois', [\App\Modules\Admin\Controllers\PoiAdminController::class, 'storeWeb'])->name('admin.pois.store');
    Route::put('/pois/{id}', [\App\Modules\Admin\Controllers\PoiAdminController::class, 'updateWeb'])->name('admin.pois.update');
    Route::delete('/pois/{id}', [\App\Modules\Admin\Controllers\PoiAdminController::class, 'destroyWeb'])->name('admin.pois.destroy');

    // Proses Logout
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    })->name('admin.logout');
});

// Rute Aplikasi Pengunjung PWA (no-store agar perubahan HTML/SW langsung terbaca)
$noCacheHeaders = [
    'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
    'Pragma' => 'no-cache',
    'Expires' => '0',
];
Route::get('/app', fn() => response()->file(public_path('app/index.html'), $noCacheHeaders));
Route::get('/app/', fn() => response()->file(public_path('app/index.html'), $noCacheHeaders));
Route::get('/app/index.html', fn() => response()->file(public_path('app/index.html'), $noCacheHeaders));
Route::get('/app/sw.js', fn() => response()->file(public_path('app/sw.js'), array_merge($noCacheHeaders, ['Content-Type' => 'application/javascript'])));

// Fallback alias jika browser atau Service Worker meminta file JS (dilindungi path traversal)
$serveSafeAppJs = function (string $file) {
    $baseDir = realpath(public_path('app/js'));
    $targetPath = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . basename($file)) : false;
    if ($baseDir && $targetPath && str_starts_with($targetPath, $baseDir . DIRECTORY_SEPARATOR) && is_file($targetPath)) {
        return response()->file($targetPath, ['Content-Type' => 'application/javascript']);
    }
    abort(404);
};

Route::get('/app/js/{file}', $serveSafeAppJs)->where('file', '[A-Za-z0-9._-]+');
Route::get('/js/{file}', $serveSafeAppJs)->where('file', '[A-Za-z0-9._-]+');

// Redirect Publik ke Aplikasi Pengunjung
Route::get('/', fn() => redirect('/app'));
Route::get('/admin', fn() => redirect('/admin/dashboard'));
Route::get('/sos', fn() => redirect()->route('admin.sos'))->name('admin.sos.fallback');
