<?php

namespace App\Modules\Admin\Controllers;

use App\Models\User;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $normalizedEmail = strtolower(trim((string) $request->email));
        $user = User::whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Alamat email tidak ditemukan dalam database.',
            ])->withInput();
        }

        // Generate token aman
        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('admin.password.reset', ['token' => $token, 'email' => $user->email]);

        // Pastikan mailer SMTP tidak diset ke 'log' atau kosong
        if (config('mail.default') === 'log') {
            return back()->withErrors([
                'email' => 'Pengiriman email belum aktif (MAIL_MAILER masih menggunakan mode "log"). Konfigurasi SMTP pengirim pada file .env terlebih dahulu.',
            ])->withInput();
        }

        // Kirim email verifikasi reset password ke email pengguna mana pun yang terdaftar
        try {
            Mail::send('emails.reset-password', [
                'user' => $user,
                'resetUrl' => $resetUrl,
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                        ->subject('🔒 Verifikasi Reset Password - Mangrove Explorer');
            });
        } catch (\Throwable $e) {
            \Log::error("Gagal kirim email reset password ke {$user->email}: " . $e->getMessage());

            // Hapus token yang gagal terkirim agar tidak menggantung
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();

            $senderEmail = config('mail.mailers.smtp.username') ?: config('mail.from.address');
            $hint = str_contains($e->getMessage(), '535') || str_contains($e->getMessage(), 'BadCredentials')
                ? " Akun email pengirim server ({$senderEmail}) ditolak oleh Gmail SMTP. Perbarui 16 digit App Password akun pengirim tersebut di file .env agar sistem dapat mengirim email ke semua pengguna."
                : '';

            return back()->withErrors([
                'email' => "Gagal mengirim email verifikasi ke {$user->email}.{$hint}",
            ])->withInput();
        }

        // Tampilkan pesan sukses hanya jika Mail::send berhasil tanpa error
        return back()->with('success', "Tautan verifikasi reset kata sandi telah dikirimkan ke alamat email <strong>{$user->email}</strong>.<br>Silakan periksa kotak masuk (Inbox) atau folder Spam email Anda, lalu klik tautan di dalam email tersebut untuk memperbarui password Anda.");
    }

    public function showResetForm(Request $request, $token)
    {
        return view('admin.auth.reset-password', [
            'token' => $token,
            'email' => $request->email ?? old('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return back()->withErrors(['email' => 'Permintaan reset password tidak valid atau sudah kadaluarsa.'])->withInput();
        }

        // Cek token hash atau token plain
        $isValidToken = Hash::check($request->token, $record->token) || ($request->token === $record->token);

        if (!$isValidToken) {
            return back()->withErrors(['email' => 'Token reset password tidak valid. Silakan ajukan ulang.'])->withInput();
        }

        // Cek kadaluarsa (> 1 jam)
        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Token reset password telah kadaluarsa. Silakan ajukan ulang.'])->withInput();
        }

        // Update password user
        $user = User::where('email', $request->email)->firstOrFail();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Hapus token yang sudah dipakai
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password Anda berhasil diperbarui! Silakan masuk dengan password baru Anda.');
    }
}
