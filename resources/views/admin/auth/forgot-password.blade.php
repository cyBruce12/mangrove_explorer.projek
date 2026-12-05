<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Mangrove Explorer</title>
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
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #ffffff;
            -webkit-box-shadow: 0 0 0px 1000px #1e293b inset;
            transition: background-color 5000s ease-in-out 0s;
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
                    <p class="text-xs font-semibold text-white/90 tracking-wide">Pemulihan Kata Sandi</p>
                </div>
            </div>

            <!-- Title -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-extrabold text-white tracking-tight">Lupa Password Akun?</h1>
                <p class="text-xs text-white/75 mt-2 leading-relaxed">
                    Masukkan alamat email admin Anda yang terdaftar. Sistem akan mengirimkan <strong>email verifikasi</strong> berisi tautan resmi untuk mengatur ulang kata sandi Anda.
                </p>
            </div>

            @if ($errors->any())
                <div class="bg-rose-950/75 border border-rose-500/50 text-white px-4 py-3 rounded-xl mb-5 text-xs sm:text-sm flex items-start gap-2.5">
                    <span class="text-base flex-shrink-0">⚠️</span>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="bg-emerald-950/75 border border-emerald-500/40 text-white p-4 rounded-xl mb-5 text-xs leading-relaxed">
                    <div class="flex items-start gap-2.5">
                        <span class="text-xl flex-shrink-0">📬</span>
                        <div>
                            <p class="font-bold text-white text-sm mb-1">Email Verifikasi Terkirim!</p>
                            <p class="text-white/90">{!! session('success') !!}</p>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.password.email') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="forgotEmail" class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">
                        Alamat Email Terdaftar
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/80">
                            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                        </div>
                        <input type="email" id="forgotEmail" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="nama@gmail.com / nama@mangrove.id"
                               class="w-full pl-11 pr-4 py-3 text-sm text-white bg-slate-800/90 border border-slate-600/70 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/25 transition placeholder-white/45">
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3.5 px-4 rounded-xl font-bold text-sm shadow-lg shadow-black/40 transition-all duration-200 transform hover:-translate-y-0.5 flex items-center justify-center gap-2 mt-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span>Kirim Email Verifikasi</span>
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-xs font-bold text-white hover:underline inline-flex items-center gap-1.5 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Kembali ke Halaman Login</span>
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
