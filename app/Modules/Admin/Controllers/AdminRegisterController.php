<?php

namespace App\Modules\Admin\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminRegisterController extends Controller
{
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['required', 'string', 'min:8', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap atau username wajib diisi.',
            'email.required' => 'Alamat email resmi wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar di sistem.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.min' => 'Nomor telepon minimal 8 digit.',
            'phone.unique' => 'Nomor telepon ini sudah terdaftar di akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $adminRole = Role::where('code', 'admin')->firstOrFail();

        $hasActiveStaff = User::whereHas('role', fn ($q) => $q->whereIn('code', ['super_admin', 'admin', 'ranger']))
            ->where('status', 'active')
            ->exists();

        $initialStatus = $hasActiveStaff ? 'suspended' : 'active';

        User::create([
            'uuid' => (string) Str::uuid(),
            'role_id' => $adminRole->id,
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => trim($validated['phone']),
            'password' => Hash::make($validated['password']),
            'status' => $initialStatus,
        ]);

        if ($initialStatus === 'suspended') {
            return redirect()->route('login')->with('success', 'Pendaftaran akun diterima! Demi keamanan, akun Anda menunggu persetujuan & aktivasi dari Admin pengelola terlebih dahulu.');
        }

        // Alihkan dulu ke menu login, jangan langsung masuk ke dashboard
        return redirect()->route('login')->with('success', 'Akun admin pertama berhasil didaftarkan! Silakan masuk dengan email dan password Anda.');
    }
}
