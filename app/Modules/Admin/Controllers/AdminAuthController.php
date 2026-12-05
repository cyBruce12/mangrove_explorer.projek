<?php

namespace App\Modules\Admin\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    private const STAFF_ROLES = ['super_admin', 'admin', 'ranger'];

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        // Mendukung input field 'login' (username/email) maupun 'email'
        $loginInput = trim((string) ($request->input('login') ?? $request->input('email') ?? ''));

        $request->merge(['login' => $loginInput]);

        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau alamat email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL) !== false;

        $query = User::with('role');
        if ($isEmail) {
            $user = $query->where('email', $loginInput)->first();
        } else {
            // Prioritaskan akun petugas saat mencari berdasarkan username (name)
            $user = $query->whereRaw('LOWER(name) = ?', [strtolower($loginInput)])
                ->whereHas('role', fn ($q) => $q->whereIn('code', self::STAFF_ROLES))
                ->first();

            if (!$user) {
                $user = User::with('role')->whereRaw('LOWER(name) = ?', [strtolower($loginInput)])->first();
            }
        }

        if (!$user || !$user->password || !Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors([
                'login' => 'Username/email atau password salah.',
            ])->withInput($request->only('login'));
        }

        if ($user->role && !in_array($user->role->code, self::STAFF_ROLES, true)) {
            return back()->withErrors([
                'login' => 'Akun Anda tidak memiliki hak akses ke Panel Admin.',
            ])->withInput($request->only('login'));
        }

        if ($user->status === 'suspended') {
            return back()->withErrors([
                'login' => 'Akun Anda sedang ditangguhkan oleh Super Admin. Hubungi pengelola kawasan.',
            ])->withInput($request->only('login'));
        }

        $user->update(['last_login_at' => now()]);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }
}
