<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Password - Mangrove Explorer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .auth-bg {
            background: radial-gradient(circle at 20% 15%, rgba(17, 24, 39, 0.90) 0%, rgba(11, 15, 25, 0.97) 55%, rgba(6, 9, 15, 1) 100%),
                        url('/app/img/latar1.jpg') center/cover no-repeat;
            min-height: 100vh;
        }
        .auth-card {
            background: linear-gradient(180deg, rgba(17, 24, 39, 0.96) 0%, rgba(15, 23, 42, 0.98) 100%);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        }
    </style>
</head>
<body class="auth-bg flex items-center justify-center p-4 sm:p-6 relative min-h-screen overflow-x-hidden text-white">
    <div class="relative z-10 w-full max-w-[440px] mx-auto">
        <div class="auth-card rounded-3xl p-6 sm:p-9">
            <!-- Brand Header -->
            <div class="flex items-center justify-center gap-3 mb-7">
                <div class="w-11 h-11 rounded-xl overflow-hidden border border-white/25 bg-slate-800 shadow-lg flex-shrink-0">
                    <img src="/admin/img/logo_admin.jpg" alt="Logo Mangrove Explorer" class="w-full h-full object-cover">
                </div>
                <div class="text-left leading-tight">
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-xl font-extrabold tracking-tight text-white">MANGROVE</span>
                        <span class="text-[11px] font-medium text-white/80">Portal Pengawas</span>
                    </div>
                    <p class="text-xs font-semibold text-white/90 tracking-wide">Buat Kata Sandi Baru</p>
                </div>
            </div>

            <div class="text-center mb-6">
                <h1 class="text-2xl font-extrabold text-white tracking-tight">Reset Kata Sandi</h1>
                <p class="text-xs text-white/75 mt-1.5">Verifikasi email berhasil. Silakan masukkan password baru Anda.</p>
            </div>

            @if ($errors->any())
                <div class="bg-rose-950/75 border border-rose-500/50 text-white px-4 py-3 rounded-xl mb-5 text-xs sm:text-sm flex items-start gap-2.5">
                    <span class="text-base flex-shrink-0">⚠️</span>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">Email Akun Terverifikasi</label>
                    <input type="email" name="email" value="{{ $email ?? old('email') }}" required readonly
                           class="w-full px-4 py-3 border border-slate-700 rounded-xl bg-slate-800/60 text-white/80 text-sm cursor-not-allowed font-medium">
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">Kata Sandi Baru</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter" autofocus
                           class="w-full px-4 py-3 text-sm text-white bg-slate-800/90 border border-slate-600/70 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/25 transition placeholder-white/45">
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">Ulangi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required placeholder="Ketik ulang kata sandi baru"
                           class="w-full px-4 py-3 text-sm text-white bg-slate-800/90 border border-slate-600/70 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/25 transition placeholder-white/45">
                </div>

                <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3.5 px-4 rounded-xl font-bold text-sm shadow-lg shadow-black/40 transition-all duration-200 transform hover:-translate-y-0.5 flex items-center justify-center gap-2 mt-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Simpan Password Baru &amp; Masuk</span>
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-xs font-bold text-white hover:underline">
                    Batal dan kembali ke Login
                </a>
            </div>

            <div class="mt-6 pt-4 border-t border-white/10 text-center space-y-0.5">
                <p class="text-[11px] font-semibold text-white/65">Mangrove Explorer</p>
                <p class="text-[11px] text-white/50">Portal Pengawas &amp; Pengelola Kawasan</p>
            </div>
        </div>
    </div>
</body>
</html>
