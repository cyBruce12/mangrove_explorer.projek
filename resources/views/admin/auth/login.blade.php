<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Panel Admin - Mangrove Explorer</title>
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
                    <p class="text-xs font-semibold text-white/90 tracking-wide">Ekowisata &amp; Konservasi</p>
                </div>
            </div>

            <!-- Greeting -->
            <div class="text-center mb-7">
                <h1 class="text-2xl sm:text-[26px] font-extrabold text-white tracking-tight">Selamat Datang</h1>
                <p class="text-xs sm:text-sm text-white/75 mt-1.5">Masuk ke panel admin Mangrove Explorer</p>
            </div>

            <!-- Server Alerts -->
            @if ($errors->any())
                <div class="bg-rose-950/75 border border-rose-500/50 text-white px-4 py-3 rounded-xl mb-5 text-xs sm:text-sm flex items-start gap-2.5">
                    <span class="text-base flex-shrink-0">⚠️</span>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="bg-emerald-950/75 border border-emerald-500/40 text-white px-4 py-3 rounded-xl mb-5 text-xs sm:text-sm flex items-start gap-2.5">
                    <span class="text-base flex-shrink-0">✅</span>
                    <div class="leading-relaxed">{{ session('success') }}</div>
                </div>
            @endif

            <!-- Client-Side Passkey Alert -->
            <div id="passkey-alert" class="hidden px-4 py-3 rounded-xl mb-5 text-xs sm:text-sm flex items-start gap-2.5"></div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <!-- Username / Email -->
                <div>
                    <label for="loginInput" class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">
                        Username / Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/80">
                            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" id="loginInput" name="login" value="{{ old('login') ?? old('email') }}" required autofocus
                               placeholder="Masukkan username atau email admin"
                               class="w-full pl-11 pr-4 py-3 text-sm text-white bg-slate-800/90 border border-slate-600/70 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/25 transition placeholder-white/45">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="passwordInput" class="block text-[11px] font-bold uppercase tracking-wider text-white mb-2">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-white/80">
                            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="password" id="passwordInput" name="password" required
                               placeholder="Masukkan password"
                               class="w-full pl-11 pr-11 py-3 text-sm text-white bg-slate-800/90 border border-slate-600/70 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/25 transition placeholder-white/45">
                        <button type="button" onclick="togglePasswordVisibility('passwordInput', 'eyeOpen', 'eyeClosed')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-white/75 hover:text-white transition"
                                aria-label="Tampilkan Password">
                            <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="flex justify-end mt-2">
                        <a href="{{ route('admin.password.request') }}" class="text-xs font-semibold text-white/90 hover:text-white hover:underline transition">
                            Lupa password?
                        </a>
                    </div>
                </div>

                <!-- Primary Login CTA -->
                <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3.5 px-4 rounded-xl font-bold text-sm shadow-lg shadow-black/40 transition-all duration-200 transform hover:-translate-y-0.5 active:scale-[0.99] flex items-center justify-center gap-2 mt-2">
                    <span>Masuk Admin</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </form>

            <!-- Divider -->
            <div class="relative flex items-center my-6">
                <div class="flex-grow border-t border-white/15"></div>
                <span class="flex-shrink mx-3 text-[11px] font-bold uppercase tracking-wider text-white/65">
                    Atau Masuk Dengan
                </span>
                <div class="flex-grow border-t border-white/15"></div>
            </div>

            <!-- Google & Passkey Login Options -->
            <div class="space-y-3">
                <a href="{{ route('admin.google.redirect', ['mode' => 'login']) }}"
                   class="w-full py-3 px-4 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-white/15 hover:border-white/30 text-white font-semibold text-xs sm:text-sm transition-all flex items-center justify-center gap-2.5 shadow-sm active:scale-[0.99]">
                    <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                    </svg>
                    <span>Masuk dengan Google</span>
                </a>

                <button type="button" id="btn-passkey-login" onclick="loginWithPasskey()"
                        class="w-full py-3 px-4 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-white/15 hover:border-white/30 text-white font-semibold text-xs sm:text-sm transition-all flex items-center justify-center gap-2.5 shadow-sm active:scale-[0.99]">
                    <svg class="w-4 h-4 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path>
                    </svg>
                    <span id="passkey-btn-label">Masuk dengan Passkey Google</span>
                </button>
            </div>

            <!-- Register Account Link -->
            <div class="mt-5 text-center">
                <p class="text-xs text-white/75">
                    Belum memiliki akun petugas?
                    <a href="{{ route('admin.register') }}" class="text-white font-bold hover:underline ml-0.5">
                        Daftar Akun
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
        function togglePasswordVisibility(inputId, openIconId, closedIconId) {
            const input = document.getElementById(inputId);
            const eyeOpen = document.getElementById(openIconId);
            const eyeClosed = document.getElementById(closedIconId);
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                if (eyeOpen) eyeOpen.classList.add('hidden');
                if (eyeClosed) eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                if (eyeOpen) eyeOpen.classList.remove('hidden');
                if (eyeClosed) eyeClosed.classList.add('hidden');
            }
        }

        function showPasskeyAlert(message, isError = true) {
            const box = document.getElementById('passkey-alert');
            if (!box) return;
            box.classList.remove('hidden', 'bg-rose-950/75', 'border-rose-500/50', 'text-white', 'bg-emerald-950/75', 'border-emerald-500/40');
            if (isError) {
                box.classList.add('bg-rose-950/75', 'border', 'border-rose-500/50', 'text-white');
                box.innerHTML = `<span class="text-base flex-shrink-0">⚠️</span><span>${message}</span>`;
            } else {
                box.classList.add('bg-emerald-950/75', 'border', 'border-emerald-500/40', 'text-white');
                box.innerHTML = `<span class="text-base flex-shrink-0">✅</span><span>${message}</span>`;
            }
        }

        function b64uToBuffer(b64u) {
            const pad = '='.repeat((4 - (b64u.length % 4)) % 4);
            const b64 = (b64u + pad).replace(/-/g, '+').replace(/_/g, '/');
            const binary = atob(b64);
            const bytes = new Uint8Array(binary.length);
            for (let i = 0; i < binary.length; i++) {
                bytes[i] = binary.charCodeAt(i);
            }
            return bytes.buffer;
        }

        function bufferToB64u(buf) {
            const bytes = new Uint8Array(buf);
            let binary = '';
            for (let i = 0; i < bytes.byteLength; i++) {
                binary += String.fromCharCode(bytes[i]);
            }
            return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
        }

        async function loginWithPasskey() {
            const btn = document.getElementById('btn-passkey-login');
            const label = document.getElementById('passkey-btn-label');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            if (!window.PublicKeyCredential || !navigator.credentials) {
                showPasskeyAlert('Browser atau perangkat ini belum mendukung fitur Passkey (WebAuthn).');
                return;
            }

            try {
                btn.disabled = true;
                label.textContent = 'Mempersiapkan Passkey...';

                const loginVal = document.getElementById('loginInput')?.value?.trim() || '';
                const optRes = await fetch('{{ route("admin.passkey.auth.options") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ login: loginVal })
                });

                const optData = await optRes.json();
                if (!optRes.ok || !optData.success) {
                    throw new Error(optData.message || 'Gagal menyiapkan sesi Passkey.');
                }

                const pubKey = optData.publicKey;
                pubKey.challenge = b64uToBuffer(pubKey.challenge);
                if (Array.isArray(pubKey.allowCredentials)) {
                    pubKey.allowCredentials = pubKey.allowCredentials.map(c => ({
                        ...c,
                        id: b64uToBuffer(c.id)
                    }));
                }

                label.textContent = 'Verifikasi di perangkat Anda...';
                const assertion = await navigator.credentials.get({ publicKey: pubKey });
                if (!assertion) {
                    throw new Error('Autentikasi Passkey dibatalkan.');
                }

                label.textContent = 'Memverifikasi tanda tangan...';
                const verifyRes = await fetch('{{ route("admin.passkey.auth.verify") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        id: assertion.id,
                        rawId: bufferToB64u(assertion.rawId),
                        response: {
                            clientDataJSON: bufferToB64u(assertion.response.clientDataJSON),
                            authenticatorData: bufferToB64u(assertion.response.authenticatorData),
                            signature: bufferToB64u(assertion.response.signature),
                            userHandle: assertion.response.userHandle ? bufferToB64u(assertion.response.userHandle) : null
                        }
                    })
                });

                const verifyData = await verifyRes.json();
                if (!verifyRes.ok || !verifyData.success) {
                    throw new Error(verifyData.message || 'Verifikasi Passkey gagal.');
                }

                showPasskeyAlert('Login Passkey berhasil! Mengalihkan ke Dashboard...', false);
                window.location.href = verifyData.redirect || '/admin/dashboard';
            } catch (err) {
                if (err.name === 'NotAllowedError') {
                    showPasskeyAlert('Permintaan Passkey dibatalkan atau belum ada Passkey Google yang tersimpan untuk situs ini.');
                } else {
                    showPasskeyAlert(err.message || 'Gagal masuk menggunakan Passkey Google.');
                }
            } finally {
                btn.disabled = false;
                label.textContent = 'Masuk dengan Passkey Google';
            }
        }
    </script>
</body>
</html>
