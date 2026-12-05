@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
@php
    $todayCount = $visitorsToday ?? $stats['today_visits'] ?? 0;
    $activeCount = $activeSessions ?? $stats['active_sessions'] ?? 0;
    $sosCount = $openSos ?? $stats['open_sos'] ?? 0;
@endphp
<div class="space-y-6">
    <!-- Live Toast Notification Saat Pengunjung Scan QR -->
    <div id="live-scan-toast" class="hidden transition-all duration-500 bg-gradient-to-r from-emerald-600 to-teal-600 text-white p-4 rounded-2xl shadow-xl flex items-center justify-between border border-emerald-400/30 animate-bounce">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-xl">🎉</div>
            <div>
                <h4 class="font-bold text-sm">Pengunjung Berhasil Check-In!</h4>
                <p id="live-scan-toast-desc" class="text-xs text-emerald-100">
                    <strong id="toast-visitor-name" class="underline">Pengunjung</strong> baru saja memindai QR Code masuk. QR Code baru telah digenerate otomatis.
                </p>
            </div>
        </div>
        <button onclick="document.getElementById('live-scan-toast').classList.add('hidden')" class="text-white/70 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-emerald-700 to-teal-600 rounded-2xl p-6 text-white relative overflow-hidden shadow-sm">
        <div class="absolute right-0 top-0 bottom-0 w-40 opacity-10">
            <span style="font-size: 8rem; line-height: 1; display: block; transform: rotate(-10deg) translate(10px,-10px);">🌿</span>
        </div>
        <h1 class="text-2xl font-bold mb-1">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}! 👋</h1>
        <p class="text-emerald-100 text-sm">Pantau aktivitas kawasan dan berikan QR Masuk kepada pengunjung dari dasbor ini.</p>
        <div class="mt-4 flex gap-3">
            <a href="{{ route('admin.live-tracking') }}" class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-4 py-2 rounded-xl text-sm font-medium transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                Buka Peta Live
            </a>
            <a href="{{ route('admin.sos') }}" class="inline-flex items-center gap-2 bg-red-500/30 hover:bg-red-500/40 backdrop-blur-sm text-white px-4 py-2 rounded-xl text-sm font-medium transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Monitor SOS
            </a>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Pengunjung Hari Ini -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-hover:bg-blue-100 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <span class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded-full font-medium">Hari ini</span>
            </div>
            <h3 id="stat-today-visits" class="text-3xl font-bold text-gray-800">{{ $todayCount }}</h3>
            <p class="text-sm text-gray-500 mt-1">Pengunjung Terdaftar</p>
        </div>

        <!-- Sesi Aktif -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center group-hover:bg-emerald-100 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="text-xs text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full font-medium flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Live
                </span>
            </div>
            <h3 id="stat-active-sessions" class="text-3xl font-bold text-gray-800">{{ $activeCount }}</h3>
            <p class="text-sm text-gray-500 mt-1">Sesi Aktif Sekarang</p>
        </div>

        <!-- SOS Aktif -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border {{ $sosCount > 0 ? 'border-red-200' : 'border-gray-100' }} hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 {{ $sosCount > 0 ? 'bg-red-50 text-red-600' : 'bg-gray-50 text-gray-400' }} rounded-xl flex items-center justify-center transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                @if($sosCount > 0)
                <span class="text-xs text-red-600 bg-red-50 px-2 py-1 rounded-full font-medium flex items-center gap-1 animate-pulse">
                    🚨 Butuh Tindakan
                </span>
                @else
                <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full font-medium">✅ Aman</span>
                @endif
            </div>
            <h3 class="text-3xl font-bold {{ $sosCount > 0 ? 'text-red-600' : 'text-gray-800' }}">{{ $sosCount }}</h3>
            <p class="text-sm text-gray-500 mt-1">SOS Belum Ditangani</p>
        </div>
    </div>

    <!-- SEKSI QR CODE LOKET GERBANG & PETA KAWASAN -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- 🎟️ KARTU UTAMA: QR GERBANG MASUK (ONE-TIME DYNAMIC QR) -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-emerald-200/80 relative flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-lg font-bold">🎟️</div>
                        <div>
                            <h3 class="text-sm font-bold text-gray-800">QR Check-In Pengunjung</h3>
                            <p class="text-[11px] text-gray-500">Arahkan layar ini ke pengunjung</p>
                        </div>
                    </div>
                    <span id="qr-live-badge" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Siap Scan
                    </span>
                </div>

                <!-- Kontainer Box QR Code -->
                <div class="my-3 flex flex-col items-center justify-center p-4 bg-slate-50 border border-dashed border-emerald-300 rounded-2xl relative">
                    <!-- Target rendering QRCode.js -->
                    <div id="gate-qrcode-container" class="p-3 bg-white rounded-xl shadow-md border border-gray-100 flex items-center justify-center transition-transform duration-300">
                        <!-- Canvas / Img QR Code digenerate oleh script -->
                    </div>

                    <!-- Token Kode & Tombol Salin -->
                    <div class="mt-3.5 flex items-center gap-2">
                        <span id="gate-qr-token-text" class="font-mono text-xs font-bold text-emerald-950 bg-white px-3 py-1.5 rounded-lg border border-gray-200 select-all shadow-xs">
                            {{ $gateQr->plain_token ?? 'Memuat...' }}
                        </span>
                        <button onclick="salinTokenQr()" class="p-1.5 text-gray-400 hover:text-emerald-700 hover:bg-white rounded-lg transition" title="Salin Kode Token">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                    </div>

                    <p class="text-[11px] text-gray-500 mt-2 text-center max-w-[260px] leading-relaxed">
                        🔒 <strong>1 QR = 1 HP Pengunjung</strong>.<br>Saat discan, QR ini <em>langsung expired</em> dan otomatis digantikan dengan QR baru tanpa perlu refresh.
                    </p>
                </div>
            </div>

            <!-- Footer & Tombol Regenerasi Manual -->
            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                <div>
                    <span class="text-gray-400">Terakhir scan:</span>
                    <strong id="qr-last-user" class="text-gray-700 block text-[11px] font-semibold">-</strong>
                </div>
                <button onclick="buatQrBaruManual()" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition active:scale-95 border border-emerald-200">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Ganti QR</span>
                </button>
            </div>
        </div>

        <!-- Peta Kawasan Mini (Col-span 2) -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between">
            <div class="flex justify-between items-center px-6 py-4 border-b border-gray-100">
                <div>
                    <h3 class="text-sm font-bold text-gray-800">📍 Peta Kawasan</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Hutan Mangrove Bengkalis, Riau</p>
                </div>
                <a href="{{ route('admin.live-tracking') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline flex items-center gap-1">
                    Buka Live Tracking →
                </a>
            </div>
            <div id="map-dashboard" class="w-full h-80 flex-grow"></div>
        </div>
    </div>

    <!-- Aksi Cepat Bawah -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-bold text-gray-800 mb-4">⚡ Menu Navigasi Singkat</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.live-tracking') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-emerald-50 transition group border border-gray-100">
                <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-lg flex items-center justify-center text-lg group-hover:bg-emerald-200 transition">🗺️</div>
                <div>
                    <p class="text-sm font-medium text-gray-800">Monitor Tracking</p>
                    <p class="text-xs text-gray-500">Lihat posisi pengunjung</p>
                </div>
            </a>
            <a href="{{ route('admin.sos') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-red-50 transition group border border-gray-100">
                <div class="w-10 h-10 bg-red-100 text-red-700 rounded-lg flex items-center justify-center text-lg group-hover:bg-red-200 transition">🚨</div>
                <div>
                    <p class="text-sm font-medium text-gray-800">Pantau SOS</p>
                    <p class="text-xs text-gray-500">{{ $openSos }} darurat terbuka</p>
                </div>
            </a>
            <a href="{{ route('admin.visits') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-blue-50 transition group border border-gray-100">
                <div class="w-10 h-10 bg-blue-100 text-blue-700 rounded-lg flex items-center justify-center text-lg group-hover:bg-blue-200 transition">📋</div>
                <div>
                    <p class="text-sm font-medium text-gray-800">Data Kunjungan</p>
                    <p class="text-xs text-gray-500">Riwayat sesi wisata</p>
                </div>
            </a>
            <a href="{{ route('admin.routes') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-purple-50 transition group border border-gray-100">
                <div class="w-10 h-10 bg-purple-100 text-purple-700 rounded-lg flex items-center justify-center text-lg group-hover:bg-purple-200 transition">🛤️</div>
                <div>
                    <p class="text-sm font-medium text-gray-800">Kelola Rute</p>
                    <p class="text-xs text-gray-500">Jalur & POI wisata</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let gateQrCodeObj = null;
    let currentGateToken = "{{ $gateQr->plain_token ?? '' }}";
    let isPollingQr = true;

    // Render visual QR Code ke dalam container
    function renderGateQr(token) {
        currentGateToken = token;
        const container = document.getElementById('gate-qrcode-container');
        const tokenText = document.getElementById('gate-qr-token-text');
        
        if (tokenText) tokenText.textContent = token;
        if (!container) return;

        container.innerHTML = '';
        gateQrCodeObj = new QRCode(container, {
            text: token,
            width: 175,
            height: 175,
            colorDark: "#022c22",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.M
        });
    }

    // Salin token ke clipboard
    function salinTokenQr() {
        if (!currentGateToken) return;
        navigator.clipboard.writeText(currentGateToken).then(() => {
            alert('Kode QR berhasil disalin: ' + currentGateToken);
        }).catch(() => {
            prompt('Salin kode QR:', currentGateToken);
        });
    }

    // Buat QR baru secara manual
    async function buatQrBaruManual() {
        try {
            const tokenMeta = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const res = await fetch('{{ route("admin.gate-qr.generate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': tokenMeta || '',
                    'ngrok-skip-browser-warning': 'true'
                }
            });
            const data = await res.json();
            if (data.success && data.token) {
                renderGateQr(data.token);
                document.getElementById('qr-last-user').textContent = 'Di-refresh manual';
            }
        } catch (e) {
            console.error('Gagal generate QR baru:', e);
        }
    }

    // Notifikasi suara chime saat QR berhasil discan
    function playScanChime() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.type = 'triangle';
            osc.frequency.setValueAtTime(523.25, ctx.currentTime);       // C5
            osc.frequency.setValueAtTime(659.25, ctx.currentTime + 0.09); // E5
            osc.frequency.setValueAtTime(783.99, ctx.currentTime + 0.18); // G5
            osc.frequency.setValueAtTime(1046.50, ctx.currentTime + 0.27);// C6

            gain.gain.setValueAtTime(0.25, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.45);

            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.45);
        } catch (e) {}
    }

    // Real-Time Poller: Cek apakah QR saat ini sudah discan oleh pengunjung
    async function loopCekStatusQr() {
        if (!isPollingQr || !currentGateToken) return;

        try {
            const res = await fetch(`{{ route("admin.gate-qr.check") }}?token=${encodeURIComponent(currentGateToken)}`, {
                headers: {
                    'Accept': 'application/json',
                    'ngrok-skip-browser-warning': 'true'
                }
            });
            if (res.ok) {
                const data = await res.json();
                
                // JIKA TERDETEKSI TELAH DISCAN:
                if (data.is_used && data.new_qr) {
                    console.log('⚡ QR Code baru saja discan oleh:', data.used_by);

                    // 1. Mainkan audio konfirmasi
                    playScanChime();

                    // 2. Tampilkan Toast Banner Notifikasi
                    const toast = document.getElementById('live-scan-toast');
                    const visitorNameEl = document.getElementById('toast-visitor-name');
                    if (toast && visitorNameEl) {
                        visitorNameEl.textContent = data.used_by || 'Pengunjung';
                        toast.classList.remove('hidden');
                        setTimeout(() => toast.classList.add('hidden'), 7000);
                    }

                    // 3. Catat nama pengunjung terakhir
                    const lastUserEl = document.getElementById('qr-last-user');
                    if (lastUserEl) {
                        lastUserEl.textContent = `${data.used_by || 'Pengunjung'} (${data.used_at || 'Baru saja'})`;
                    }

                    // 4. Update angka statistik live
                    if (data.stats) {
                        const todayEl = document.getElementById('stat-today-visits');
                        const activeEl = document.getElementById('stat-active-sessions');
                        if (todayEl) todayEl.textContent = data.stats.today_visits;
                        if (activeEl) activeEl.textContent = data.stats.active_sessions;
                    }

                    // 5. Animasi flash hijau pada box QR
                    const qrContainer = document.getElementById('gate-qrcode-container');
                    if (qrContainer) {
                        qrContainer.classList.add('ring-4', 'ring-emerald-400', 'scale-105');
                        setTimeout(() => {
                            qrContainer.classList.remove('ring-4', 'ring-emerald-400', 'scale-105');
                        }, 700);
                    }

                    // 6. Langsung ganti QR Code baru seketika TANPA refresh browser!
                    renderGateQr(data.new_qr.token);
                }
            }
        } catch (e) {
            console.warn('Cek status QR poller error:', e);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Render QR pertama kali saat halaman dimuat
        if (currentGateToken) {
            renderGateQr(currentGateToken);
        }

        // Jalankan polling setiap 1.5 detik
        setInterval(loopCekStatusQr, 1500);

        // Peta Mini Dashboard
        const map = new maplibregl.Map({
            container: 'map-dashboard',
            style: {
                version: 8,
                sources: {
                    'google-satellite': {
                        type: 'raster',
                        tiles: ['https://mt1.google.com/vt/lyrs=s&x={x}&y={y}&z={z}'],
                        tileSize: 256
                    }
                },
                layers: [{ id: 'google-satellite', type: 'raster', source: 'google-satellite' }]
            },
            center: [102.082856, 1.488776],
            zoom: 16.5,
            attributionControl: false,
        });

        map.addControl(new maplibregl.NavigationControl(), 'top-right');

        map.on('load', function() {
            const el = document.createElement('div');
            el.innerHTML = `<div style="width:30px;height:30px;background:#059669;border:3px solid white;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;font-size:14px;">🌿</div>`;
            new maplibregl.Marker(el)
                .setLngLat([102.082856, 1.488776])
                .setPopup(new maplibregl.Popup({ offset: 25 }).setHTML('<b>Gerbang & Gazebo Masuk</b><br>Pusat Pemantauan Mangrove'))
                .addTo(map);
        });
    });
</script>
@endpush
