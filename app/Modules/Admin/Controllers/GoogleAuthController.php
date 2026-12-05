<?php

namespace App\Modules\Admin\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    private const STAFF_ROLES = ['super_admin', 'admin', 'ranger'];

    /**
     * Arahkan admin ke halaman persetujuan OAuth 2.0 Google
     */
    public function redirect(Request $request)
    {
        $clientId = config('services.google.client_id');
        $redirectUri = config('services.google.redirect');

        if (empty($clientId) || empty($redirectUri)) {
            return redirect()->route('login')->withErrors([
                'login' => 'Konfigurasi Google OAuth belum lengkap di file .env (GOOGLE_CLIENT_ID / GOOGLE_REDIRECT_URI).',
            ]);
        }

        $mode = $request->query('mode') === 'register' ? 'register' : 'login';
        $state = Str::random(40);

        $request->session()->put('google_oauth_state', $state);
        $request->session()->put('google_oauth_mode', $mode);

        // Simpan juga di cache singkat (10 menit) untuk ketahanan lintas host (misal dari localhost ke ngrok callback)
        Cache::put('google_oauth_' . $state, [
            'mode' => $mode,
        ], now()->addMinutes(10));

        $params = [
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'access_type' => 'online',
            'prompt' => 'select_account',
            'state' => $state,
        ];

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
    }

    /**
     * Callback dari Google OAuth 2.0
     */
    public function callback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('login')->withErrors([
                'login' => 'Login Google dibatalkan atau ditolak oleh pengguna.',
            ]);
        }

        $state = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        $sessionState = (string) $request->session()->pull('google_oauth_state', '');
        $sessionMode = (string) $request->session()->pull('google_oauth_mode', 'login');
        $cachedState = $state ? Cache::pull('google_oauth_' . $state) : null;

        $isValidState = $state !== '' && (
            ($sessionState !== '' && hash_equals($sessionState, $state)) ||
            is_array($cachedState)
        );

        if (!$isValidState || $code === '') {
            return redirect()->route('login')->withErrors([
                'login' => 'Sesi autentikasi Google tidak valid atau telah kadaluarsa. Silakan coba lagi.',
            ]);
        }

        $mode = $cachedState['mode'] ?? $sessionMode;

        try {
            $tokenResponse = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'code' => $code,
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => config('services.google.redirect'),
                'grant_type' => 'authorization_code',
            ]);

            if (!$tokenResponse->successful()) {
                \Log::warning('Google token exchange failed', ['body' => $tokenResponse->body()]);
                return redirect()->route('login')->withErrors([
                    'login' => 'Gagal menukarkan kode verifikasi Google. Periksa Client Secret atau Redirect URI di Google Console.',
                ]);
            }

            $accessToken = $tokenResponse->json('access_token');
            $profileResponse = Http::withToken($accessToken)
                ->timeout(15)
                ->get('https://www.googleapis.com/oauth2/v3/userinfo');

            if (!$profileResponse->successful()) {
                return redirect()->route('login')->withErrors([
                    'login' => 'Gagal mengambil profil akun Google Anda.',
                ]);
            }

            $googleUser = $profileResponse->json();
            $email = $googleUser['email'] ?? null;
            $name = $googleUser['name'] ?? 'Admin Mangrove';

            if (!$email) {
                return redirect()->route('login')->withErrors([
                    'login' => 'Akun Google tidak menyertakan alamat email yang valid.',
                ]);
            }

            $user = User::with('role')->whereRaw('LOWER(email) = ?', [strtolower($email)])->first();

            if ($user) {
                if ($user->role && !in_array($user->role->code, self::STAFF_ROLES, true)) {
                    return redirect()->route('login')->withErrors([
                        'login' => "Email {$email} terdaftar sebagai akun non-petugas dan tidak diizinkan masuk ke Panel Admin.",
                    ]);
                }

                if ($user->status === 'suspended') {
                    return redirect()->route('login')->withErrors([
                        'login' => "Akun {$email} sedang ditangguhkan oleh Super Admin.",
                    ]);
                }

                $user->forceFill([
                    'last_login_at' => now(),
                ])->save();

                Auth::login($user, true);
                $request->session()->regenerate();

                return redirect()->intended(route('admin.dashboard'));
            }

            // Akun belum terdaftar
            if ($mode === 'register') {
                $adminRole = Role::where('code', 'admin')->firstOrFail();

                $hasActiveStaff = User::whereHas('role', fn ($q) => $q->whereIn('code', self::STAFF_ROLES))
                    ->where('status', 'active')
                    ->exists();
                $initialStatus = $hasActiveStaff ? 'suspended' : 'active';

                $newUser = User::create([
                    'uuid' => (string) Str::uuid(),
                    'role_id' => $adminRole->id,
                    'name' => Str::limit($name, 120, ''),
                    'email' => strtolower($email),
                    'password' => Hash::make(Str::random(32)),
                    'status' => $initialStatus,
                    'last_login_at' => $initialStatus === 'active' ? now() : null,
                ]);

                if ($initialStatus === 'suspended') {
                    return redirect()->route('login')
                        ->with('success', "Pendaftaran Google ({$email}) diterima! Demi keamanan, akun Anda menunggu aktivasi dari Admin pengelola.");
                }

                Auth::login($newUser, true);
                $request->session()->regenerate();

                return redirect()->route('admin.dashboard')
                    ->with('success', "Akun petugas berhasil didaftarkan menggunakan Google ({$email})!");
            }

            return redirect()->route('admin.register')->withErrors([
                'email' => "Akun Google ({$email}) belum terdaftar sebagai petugas admin. Silakan daftar akun terlebih dahulu di sini atau klik 'Daftar dengan Google'.",
            ]);
        } catch (\Throwable $e) {
            \Log::error('Google OAuth Error: ' . $e->getMessage());
            return redirect()->route('login')->withErrors([
                'login' => 'Terjadi kesalahan saat memproses autentikasi Google. Silakan coba lagi.',
            ]);
        }
    }
}
