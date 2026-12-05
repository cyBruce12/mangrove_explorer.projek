<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Mangrove Admin</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- MapLibre CSS (Untuk Peta) -->
    <link href="https://unpkg.com/maplibre-gl@3.6.2/dist/maplibre-gl.css" rel="stylesheet" />
    <script src="https://unpkg.com/maplibre-gl@3.6.2/dist/maplibre-gl.js"></script>

    <!-- QRCode.js (Untuk Generator QR Code Realtime) -->
    <script src="/admin/js/qrcode.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }

        /* Sidebar active states */
        .nav-link.active-green { background: rgba(16,185,129,0.15); color: #10b981; border-left: 3px solid #10b981; }
        .nav-link.active-red { background: rgba(239,68,68,0.15); color: #ef4444; border-left: 3px solid #ef4444; }
        .nav-link { border-left: 3px solid transparent; }

        /* Pulse animation */
        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(1.5); opacity: 0; }
        }
        .pulse-dot::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: #10b981;
            animation: pulse-ring 1.5s ease-out infinite;
        }
        .pulse-dot { position: relative; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Backdrop Overlay for Mobile Sidebar -->
    <div id="sidebarBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-black/60 z-40 hidden md:hidden backdrop-blur-sm transition-opacity"></div>

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar (Responsive: sliding on mobile, fixed width on md+) -->
        <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 text-white flex-shrink-0 flex flex-col shadow-2xl transform -translate-x-full md:translate-x-0 md:static md:inset-auto transition-transform duration-300 ease-in-out">
            <!-- Brand -->
            <div class="p-4 sm:p-5 border-b border-gray-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl overflow-hidden border border-emerald-500/40 shadow-md flex-shrink-0 bg-white/10">
                        <img src="/admin/img/logo_admin.jpg" alt="Logo Mangrove" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-white leading-tight">Mangrove Explorer</h1>
                        <p class="text-xs text-emerald-400 font-medium">Portal Admin</p>
                    </div>
                </div>
                <!-- Mobile Close Button -->
                <button type="button" onclick="toggleAdminSidebar()" class="md:hidden text-gray-400 hover:text-white p-1 rounded-lg focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <!-- Navigation Links -->
            <nav class="p-3 space-y-1 flex-grow overflow-y-auto">
                <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-3 pt-2 pb-1">Pemantauan</p>

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition text-sm font-medium {{ request()->is('admin/dashboard*') ? 'active-green text-emerald-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                
                <!-- Live Tracking -->
                <a href="{{ route('admin.live-tracking') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition text-sm font-medium {{ request()->is('admin/live-tracking*') ? 'active-green text-emerald-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="flex-1">Peta Live</span>
                    <span class="flex items-center gap-1">
                        <span class="w-2 h-2 bg-emerald-400 rounded-full pulse-dot"></span>
                    </span>
                </a>
                
                <!-- Kunjungan -->
                <a href="{{ route('admin.visits') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition text-sm font-medium {{ request()->is('admin/visits*') ? 'active-green text-emerald-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Kunjungan
                </a>

                <!-- Statistik & Rekapan -->
                <a href="{{ route('admin.stats') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition text-sm font-medium {{ request()->is('admin/stats*') ? 'active-green text-emerald-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Statistik & Rekap
                </a>
                
                <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-3 pt-4 pb-1">Darurat</p>

                <!-- SOS -->
                <a href="{{ route('admin.sos') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition text-sm font-medium {{ request()->is('admin/sos*') ? 'active-red text-red-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    SOS Darurat
                </a>
                
                <!-- Alerts -->
                <a href="{{ route('admin.alerts') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition text-sm font-medium {{ request()->is('admin/alerts*') ? 'active-green text-emerald-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    Peringatan
                </a>
                
                <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-3 pt-4 pb-1">Konten</p>

                <!-- Rute -->
                <a href="{{ route('admin.routes') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition text-sm font-medium {{ request()->is('admin/routes*') ? 'active-green text-emerald-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    Manajemen Rute
                </a>
                
                <!-- POI -->
                <a href="{{ route('admin.pois') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition text-sm font-medium {{ request()->is('admin/pois*') ? 'active-green text-emerald-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Titik Poin (POI)
                </a>

                <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-3 pt-4 pb-1">Pengaturan</p>

                <!-- Kelola Admin -->
                <a href="{{ route('admin.admins') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition text-sm font-medium {{ request()->is('admin/admins*') ? 'active-green text-emerald-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Kelola Admin
                </a>
            </nav>

            <!-- User Profile -->
            <div class="p-4 border-t border-gray-800 space-y-2">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-9 h-9 bg-emerald-600 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email ?? '' }}</p>
                    </div>
                </div>
                <button type="button" onclick="openPasskeyModal()"
                        class="w-full flex items-center gap-2 px-3 py-2 text-xs font-medium text-emerald-300 bg-emerald-950/50 hover:bg-emerald-900/50 border border-emerald-700/40 rounded-lg transition">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path>
                    </svg>
                    <span>Kelola Passkey Google</span>
                </button>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-sm text-gray-400 hover:text-red-400 hover:bg-red-900/20 rounded-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden min-w-0">
            <!-- Header -->
            <header class="bg-white border-b border-gray-200 px-4 sm:px-6 py-3.5 sm:py-4 flex justify-between items-center z-10 shadow-sm flex-shrink-0">
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger Button -->
                    <button type="button" onclick="toggleAdminSidebar()" class="md:hidden p-2 -ml-1 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition focus:outline-none" aria-label="Buka Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>

                    <div>
                        <h2 class="text-sm sm:text-base font-bold text-gray-800 leading-tight">@yield('title', 'Dashboard')</h2>
                        <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-4">
                    <div class="hidden sm:flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-700 px-3 py-1.5 rounded-full text-xs font-semibold">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                        Sistem Aktif
                    </div>
                    <div class="text-xs sm:text-sm text-gray-600">
                        Halo, <strong class="text-gray-800">{{ auth()->user()->name ?? 'Admin' }}</strong>
                    </div>
                </div>
            </header>
            
            <!-- Content Area -->
            <div class="flex-1 overflow-auto p-4 sm:p-6 bg-gray-50">
                @yield('content')
            </div>
        </main>
    </div>
    
    <!-- Modal Kelola Passkey Google -->
    <div id="passkeyModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-emerald-800 to-teal-700 text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="text-xl">🔐</span>
                    <div>
                        <h3 class="text-sm font-bold">Passkey Google &amp; Biometrik</h3>
                        <p class="text-[11px] text-emerald-100">Login cepat tanpa mengetik password</p>
                    </div>
                </div>
                <button type="button" onclick="closePasskeyModal()" class="text-white/80 hover:text-white text-xl leading-none">&times;</button>
            </div>

            <div class="p-6 space-y-4">
                <div id="modal-passkey-msg" class="hidden p-3 rounded-xl text-xs font-medium"></div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Perangkat / Passkey Baru</label>
                    <div class="flex gap-2">
                        <input type="text" id="new-passkey-name" value="Passkey Google" placeholder="Contoh: HP Chrome / Laptop"
                               class="flex-1 px-3 py-2 text-xs sm:text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <button type="button" id="btn-register-passkey" onclick="registerNewPasskey()"
                                class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition whitespace-nowrap">
                            + Daftarkan
                        </button>
                    </div>
                    <p class="text-[11px] text-gray-500 mt-1.5">Klik "+ Daftarkan" untuk menyimpan Passkey ke Google Password Manager atau biometrik perangkat ini.</p>
                </div>

                <div class="border-t border-gray-100 pt-3">
                    <p class="text-xs font-bold text-gray-700 mb-2">Passkey Terdaftar</p>
                    <div id="passkey-list-container" class="space-y-2 max-h-52 overflow-y-auto text-xs text-gray-500">
                        Memuat daftar passkey...
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar && backdrop) {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            }
        }

        function pkB64uToBuffer(b64u) {
            const pad = '='.repeat((4 - (b64u.length % 4)) % 4);
            const b64 = (b64u + pad).replace(/-/g, '+').replace(/_/g, '/');
            const binary = atob(b64);
            const bytes = new Uint8Array(binary.length);
            for (let i = 0; i < binary.length; i++) bytes[i] = binary.charCodeAt(i);
            return bytes.buffer;
        }

        function pkBufferToB64u(buf) {
            const bytes = new Uint8Array(buf);
            let binary = '';
            for (let i = 0; i < bytes.byteLength; i++) binary += String.fromCharCode(bytes[i]);
            return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
        }

        function showModalPasskeyMsg(msg, isError = false) {
            const el = document.getElementById('modal-passkey-msg');
            if (!el) return;
            el.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'border-red-200', 'bg-emerald-50', 'text-emerald-800', 'border-emerald-200');
            if (isError) {
                el.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
            } else {
                el.classList.add('bg-emerald-50', 'text-emerald-800', 'border', 'border-emerald-200');
            }
            el.textContent = msg;
        }

        function openPasskeyModal() {
            const modal = document.getElementById('passkeyModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                loadAdminPasskeys();
            }
        }

        function closePasskeyModal() {
            const modal = document.getElementById('passkeyModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        async function loadAdminPasskeys() {
            const container = document.getElementById('passkey-list-container');
            if (!container) return;
            try {
                const res = await fetch('{{ route("admin.passkey.index") }}', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (!data.success || !data.passkeys.length) {
                    container.innerHTML = '<div class="p-3 bg-gray-50 rounded-xl text-center text-gray-400">Belum ada Passkey terdaftar di akun ini.</div>';
                    return;
                }
                container.innerHTML = data.passkeys.map(p => `
                    <div class="flex items-center justify-between p-2.5 bg-gray-50 border border-gray-200 rounded-xl">
                        <div class="min-w-0">
                            <p class="font-bold text-gray-800 truncate">🔑 ${p.name}</p>
                            <p class="text-[11px] text-gray-500">Dibuat: ${p.created_at}${p.last_used_at ? ' • Dipakai: ' + p.last_used_at : ''}</p>
                        </div>
                        <button type="button" onclick="deleteAdminPasskey(${p.id})" class="text-xs font-semibold text-red-600 hover:text-red-800 px-2 py-1 rounded hover:bg-red-50">
                            Hapus
                        </button>
                    </div>
                `).join('');
            } catch (e) {
                container.innerHTML = '<div class="p-3 bg-red-50 text-red-600 rounded-xl">Gagal memuat daftar Passkey.</div>';
            }
        }

        async function registerNewPasskey() {
            const btn = document.getElementById('btn-register-passkey');
            const nameInput = document.getElementById('new-passkey-name');
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            if (!window.PublicKeyCredential || !navigator.credentials) {
                showModalPasskeyMsg('Browser ini tidak mendukung fitur WebAuthn / Passkey.', true);
                return;
            }

            try {
                btn.disabled = true;
                btn.textContent = 'Menyiapkan...';

                const optRes = await fetch('{{ route("admin.passkey.register.options") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
                });
                const optData = await optRes.json();
                if (!optRes.ok || !optData.success) {
                    throw new Error(optData.message || 'Gagal meminta opsi pendaftaran Passkey.');
                }

                const pubKey = optData.publicKey;
                pubKey.challenge = pkB64uToBuffer(pubKey.challenge);
                pubKey.user.id = pkB64uToBuffer(pubKey.user.id);
                if (Array.isArray(pubKey.excludeCredentials)) {
                    pubKey.excludeCredentials = pubKey.excludeCredentials.map(c => ({ ...c, id: pkB64uToBuffer(c.id) }));
                }

                const credential = await navigator.credentials.create({ publicKey: pubKey });
                if (!credential) {
                    throw new Error('Pendaftaran Passkey dibatalkan.');
                }

                const spki = typeof credential.response.getPublicKey === 'function' ? credential.response.getPublicKey() : null;
                const alg = typeof credential.response.getPublicKeyAlgorithm === 'function' ? credential.response.getPublicKeyAlgorithm() : -7;
                const transports = typeof credential.response.getTransports === 'function' ? credential.response.getTransports() : [];

                const verifyRes = await fetch('{{ route("admin.passkey.register.verify") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({
                        id: credential.id,
                        name: nameInput?.value?.trim() || 'Passkey Google',
                        response: {
                            clientDataJSON: pkBufferToB64u(credential.response.clientDataJSON),
                            attestationObject: pkBufferToB64u(credential.response.attestationObject),
                            publicKey: spki ? pkBufferToB64u(spki) : '',
                            publicKeyAlgorithm: alg,
                            transports: transports
                        }
                    })
                });
                const verifyData = await verifyRes.json();
                if (!verifyRes.ok || !verifyData.success) {
                    throw new Error(verifyData.message || 'Gagal menyimpan Passkey.');
                }

                showModalPasskeyMsg(verifyData.message || 'Passkey Google berhasil didaftarkan!', false);
                loadAdminPasskeys();
            } catch (err) {
                showModalPasskeyMsg(err.name === 'NotAllowedError' ? 'Pendaftaran Passkey dibatalkan di perangkat.' : (err.message || 'Gagal mendaftarkan Passkey.'), true);
            } finally {
                btn.disabled = false;
                btn.textContent = '+ Daftarkan';
            }
        }

        async function deleteAdminPasskey(id) {
            if (!confirm('Hapus Passkey ini dari akun Anda?')) return;
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const res = await fetch(`/admin/passkeys/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
            });
            const data = await res.json();
            if (data.success) {
                showModalPasskeyMsg('Passkey dihapus.', false);
                loadAdminPasskeys();
            }
        }
        function encodeImageFileToDataUri(file, maxWidth = 1400) {
            return new Promise((resolve) => {
                if (!file || !file.type.startsWith('image/')) return resolve(null);
                const img = new Image();
                const objectUrl = URL.createObjectURL(file);
                img.onload = function() {
                    URL.revokeObjectURL(objectUrl);
                    let w = img.width, h = img.height;
                    if (w > maxWidth) {
                        h = Math.round((h * maxWidth) / w);
                        w = maxWidth;
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                    try {
                        resolve(canvas.toDataURL('image/jpeg', 0.85));
                    } catch (err) {
                        const reader = new FileReader();
                        reader.onload = (ev) => resolve(ev.target.result);
                        reader.onerror = () => resolve(null);
                        reader.readAsDataURL(file);
                    }
                };
                img.onerror = function() {
                    URL.revokeObjectURL(objectUrl);
                    const reader = new FileReader();
                    reader.onload = (ev) => resolve(ev.target.result);
                    reader.onerror = () => resolve(null);
                    reader.readAsDataURL(file);
                };
                img.src = objectUrl;
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form[enctype="multipart/form-data"]').forEach((form) => {
                let isPrepared = false;
                form.addEventListener('submit', async function(e) {
                    if (isPrepared) return;
                    const coverInput = form.querySelector('input[type="file"][name="cover_image"]');
                    const galleryInput = form.querySelector('input[type="file"][name="gallery_images[]"]');
                    const hasCover = Boolean(coverInput && coverInput.files && coverInput.files.length > 0);
                    const hasGallery = Boolean(galleryInput && galleryInput.files && galleryInput.files.length > 0);
                    if (!hasCover && !hasGallery) return;

                    e.preventDefault();
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn) {
                        btn.disabled = true;
                        btn.textContent = 'Memproses & Mengunggah Foto...';
                    }

                    form.querySelectorAll('input[data-encoded-upload="1"]').forEach((el) => el.remove());

                    try {
                        if (hasCover) {
                            const uri = await encodeImageFileToDataUri(coverInput.files[0]);
                            if (uri) {
                                const hidden = document.createElement('input');
                                hidden.type = 'hidden';
                                hidden.name = 'cover_image_data';
                                hidden.value = uri;
                                hidden.setAttribute('data-encoded-upload', '1');
                                form.appendChild(hidden);
                                coverInput.value = '';
                            }
                        }

                        if (hasGallery) {
                            const encodedGallery = [];
                            for (const f of Array.from(galleryInput.files)) {
                                const uri = await encodeImageFileToDataUri(f);
                                if (uri) encodedGallery.push(uri);
                            }
                            if (encodedGallery.length === galleryInput.files.length) {
                                encodedGallery.forEach((uri) => {
                                    const hidden = document.createElement('input');
                                    hidden.type = 'hidden';
                                    hidden.name = 'gallery_images_data[]';
                                    hidden.value = uri;
                                    hidden.setAttribute('data-encoded-upload', '1');
                                    form.appendChild(hidden);
                                });
                                galleryInput.value = '';
                            }
                        }
                    } catch (err) {
                        console.warn('Gagal memproses pratinjau unggahan:', err);
                    }

                    isPrepared = true;
                    form.submit();
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
