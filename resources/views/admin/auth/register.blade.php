<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Petugas - Mangrove Explorer</title>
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
    <div class="relative z-10 w-full max-w-[460px] mx-auto">
        <div class="auth-card rounded-3xl p-6 sm:p-9">
            <!-- Brand Header -->
            <div class="flex items-center justify-center gap-3 mb-6">
                <div class="w-11 h-11 rounded-xl overflow-hidden border border-white/25 bg-slate-800 shadow-lg flex-shrink-0">
                    <img src="/admin/img/logo_admin.jpg" alt="Logo Mangrove Explorer" class="w-full h-full object-cover">
                </div>
                <div class="text-left leading-tight">
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-xl font-extrabold tracking-tight text-white">MANGROVE</span>
                        <span class="text-[11px] font-medium text-white/80">Portal Pengawas</span>
                    </div>
                    <p class="text-xs font-semibold text-white/90 tracking-wide">Ekowisata &amp; Konservasi</p>
                </div>
            </div>

            <!-- Greeting -->
            <div class="text-center mb-6">
                <h1 class="text-2xl sm:text-[26px] font-extrabold text-white tracking-tight">Daftar Akun Petugas</h1>
                <p class="text-xs sm:text-sm text-white/75 mt-1.5">Buat akun akses panel admin Mangrove Explorer</p>
            </div>

            <!-- Notice -->
            <div class="bg-slate-800/80 border border-white/15 text-white px-3.5 py-2.5 rounded-xl mb-5 text-xs flex items-start gap-2.5">
                <span class="text-sm flex-shrink-0">🛡️</span>
                <span>Akun yang didaftarkan memiliki peran <strong>Admin</strong> dan memerlukan aktivasi oleh pengelola aktif sebelum dapat digunakan masuk.</span>
            </div>

            @if ($errors->any())
                <div class="bg-rose-950/75 border border-rose-500/50 text-white px-4 py-3 rounded-xl mb-5 text-xs sm:text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Register Form -->
            <form method="POST" action="{{ route('admin.register.store') }}" class="space-y-4">
                @csrf

                <!-- Nama / Username -->
                <div>
                    <label for="regName" class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">
                        Username / Nama Lengkap
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/80">
                            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" id="regName" name="name" value="{{ old('name') }}" required autofocus
                               placeholder="Contoh: Rian Pratama"
                               class="w-full pl-11 pr-4 py-3 text-sm text-white bg-slate-800/90 border border-slate-600/70 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/25 transition placeholder-white/45">
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label for="regEmail" class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">
                        Alamat Email Resmi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/80">
                            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                        </div>
                        <input type="email" id="regEmail" name="email" value="{{ old('email') }}" required
                               placeholder="nama@gmail.com / nama@mangrove.id"
                               class="w-full pl-11 pr-4 py-3 text-sm text-white bg-slate-800/90 border border-slate-600/70 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/25 transition placeholder-white/45">
                    </div>
                </div>

                <!-- Nomor Telepon -->
                <div>
                    <label for="regPhone" class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">
                        Nomor Telepon / WhatsApp
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/80">
                            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                            </svg>
                        </div>
                        <input type="tel" id="regPhone" name="phone" value="{{ old('phone') }}" required
                               placeholder="Contoh: 081234567890"
                               class="w-full pl-11 pr-4 py-3 text-sm text-white bg-slate-800/90 border border-slate-600/70 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/25 transition placeholder-white/45">
                    </div>
                </div>

                <!-- Password & Konfirmasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="regPassword" class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/80">
                                <svg class="w-[17px] h-[17px]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <input type="password" id="regPassword" name="password" required
                                   placeholder="Min 8 karakter"
                                   class="w-full pl-10 pr-10 py-3 text-sm text-white bg-slate-800/90 border border-slate-600/70 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/25 transition placeholder-white/45">
                            <button type="button" onclick="togglePwd('regPassword')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-white/75 hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="regPasswordConfirm" class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">
                            Konfirmasi
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/80">
                                <svg class="w-[17px] h-[17px]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <input type="password" id="regPasswordConfirm" name="password_confirmation" required
                                   placeholder="Ulangi password"
                                   class="w-full pl-10 pr-10 py-3 text-sm text-white bg-slate-800/90 border border-slate-600/70 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/25 transition placeholder-white/45">
                            <button type="button" onclick="togglePwd('regPasswordConfirm')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-white/75 hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Primary Submit CTA -->
                <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3.5 px-4 rounded-xl font-bold text-sm shadow-lg shadow-black/40 transition-all duration-200 transform hover:-translate-y-0.5 active:scale-[0.99] flex items-center justify-center gap-2 mt-2">
                    <span>Daftarkan Akun Petugas</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </form>

            <!-- Divider -->
            <div class="relative flex items-center my-5">
                <div class="flex-grow border-t border-white/15"></div>
                <span class="flex-shrink mx-3 text-[11px] font-bold uppercase tracking-wider text-white/65">
                    Atau Daftar Dengan
                </span>
                <div class="flex-grow border-t border-white/15"></div>
            </div>

            <!-- Google Register Option -->
            <a href="{{ route('admin.google.redirect', ['mode' => 'register']) }}"
               class="w-full py-3 px-4 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-white/15 hover:border-white/30 text-white font-semibold text-xs sm:text-sm transition-all flex items-center justify-center gap-2.5 shadow-sm active:scale-[0.99]">
                <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                </svg>
                <span>Daftar dengan Google</span>
            </a>

            <!-- Login Link -->
            <div class="mt-5 text-center">
                <p class="text-xs text-white/75">
                    Sudah terdaftar sebagai petugas?
                    <a href="{{ route('login') }}" class="text-white font-bold hover:underline ml-0.5">
                        Masuk di sini
                    </a>
                </p>
            </div>

            <!-- Card Footer -->
            <div class="mt-6 pt-4 border-t border-white/10 text-center space-y-0.5">
                <p class="text-[11px] font-semibold text-white/65">Mangrove Explorer</p>
                <p class="text-[11px] text-white/50">Portal Pengawas &amp; Pengelola Kawasan</p>
            </div>
        </div>
    </div>

    <script>
        function togglePwd(id) {
            const el = document.getElementById(id);
            if (el) el.type = el.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
