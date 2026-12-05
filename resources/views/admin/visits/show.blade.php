@extends('admin.layout')

@section('title', 'Detail Kunjungan - ' . ($visit->user->name ?? 'Pengunjung'))

@section('content')
<div class="space-y-6">
    <!-- Header & Navigasi Kembali -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Dashboard</a>
                <span>&rsaquo;</span>
                <a href="{{ route('admin.visits') }}" class="hover:text-emerald-700">Kunjungan</a>
                <span>&rsaquo;</span>
                <span class="text-gray-700 font-semibold">Detail Sesi</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                <span>👣 Detail Kunjungan Pengunjung</span>
                @if($visit->status === 'completed')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                        ✅ Selesai / Checkout
                    </span>
                @elseif($visit->status === 'in_progress')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-300 animate-pulse">
                        🧭 Sedang Menjelajah (Live Tracking)
                    </span>
                @elseif($visit->status === 'checked_in')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-300">
                        🟡 Check-in (Memilih Rute)
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700 border border-gray-300">
                        {{ ucfirst($visit->status) }}
                    </span>
                @endif
            </h1>
            <p class="text-xs text-gray-400 font-mono mt-1">UUID: {{ $visit->uuid }}</p>
        </div>

        <div class="flex items-center gap-2">
            @if(in_array($visit->status, ['in_progress', 'checked_in']))
                <button onclick="warnVisitorShow('{{ $visit->uuid }}', '{{ $visit->user?->name ?? 'Pengunjung' }}')"
                        class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5">
                    <span>⚠️ Ingatkan Checkout</span>
                </button>
                <button onclick="forceCheckoutVisitorShow('{{ $visit->uuid }}', '{{ $visit->user?->name ?? 'Pengunjung' }}')"
                        class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5">
                    <span>🛑 Paksa Check-out</span>
                </button>
            @endif
            <a href="{{ route('admin.visits') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-semibold rounded-xl shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar
            </a>
        </div>
    </div>

    <!-- Ringkasan Statistik Utama -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Durasi -->
        <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl font-bold">⏱️</div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Total Durasi Aktivitas</p>
                <p class="text-lg font-bold text-gray-900 mt-0.5">{{ $durationFormatted }}</p>
            </div>
        </div>

        <!-- Rute -->
        <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold">🛤️</div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Rute Terpilih</p>
                <p class="text-sm font-bold text-gray-900 mt-0.5 truncate max-w-[180px]">
                    {{ $visit->route->name ?? 'Belum Memilih Rute' }}
                </p>
            </div>
        </div>

        <!-- Waktu Check-in -->
        <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl font-bold">🎟️</div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Waktu Check-In Gerbang</p>
                <p class="text-sm font-bold text-gray-900 mt-0.5">
                    {{ $visit->checked_in_at ? \Carbon\Carbon::parse($visit->checked_in_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                </p>
            </div>
        </div>

        <!-- Rombongan -->
        <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl font-bold">👥</div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Jumlah Pengunjung</p>
                <p class="text-lg font-bold text-gray-900 mt-0.5">{{ $visit->party_size ?? 1 }} Orang</p>
                @if($visit->party_size > 1)
                    <span class="text-[10px] text-purple-700 font-semibold bg-purple-50 px-2 py-0.5 rounded-full">Rombongan / Regu</span>
                @else
                    <span class="text-[10px] text-gray-500 font-medium bg-gray-100 px-2 py-0.5 rounded-full">Individu</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Informasi Rinci Grid (2 Kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- KARTU 1: DATA IDENTITAS PENGUNJUNG -->
        <div class="bg-white rounded-2xl p-6 shadow-xs border border-gray-100">
            <div class="flex items-center gap-3 pb-4 mb-4 border-b border-gray-100">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-lg">👤</div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Biodata Pengunjung</h3>
                    <p class="text-xs text-gray-500">Data yang diisi saat registrasi digital</p>
                </div>
            </div>

            <dl class="space-y-3.5 text-sm">
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Nama Lengkap</dt>
                    <dd class="font-bold text-gray-900">{{ $visit->user->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Kota / Daerah Asal</dt>
                    <dd class="font-medium text-gray-800">{{ $visit->user->origin_city ?? '-' }}</dd>
                </div>
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Instansi / Rombongan</dt>
                    <dd class="font-medium text-gray-800">{{ $visit->user->organization ?? '-' }}</dd>
                </div>
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Tujuan Kunjungan (Sesi Ini)</dt>
                    <dd>
                        @php
                            $sessionPurpose = $visit->visitPurpose ?? $visit->user?->visitPurpose;
                        @endphp
                        @if($sessionPurpose && str_contains(strtolower($sessionPurpose->name), 'mancing'))
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                🎣 {{ $sessionPurpose->name }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                {{ $sessionPurpose->name ?? 'Wisata / Kunjungan Umum' }}
                            </span>
                        @endif
                    </dd>
                </div>
                @if(!empty($visit->user?->email))
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Email Pengunjung</dt>
                    <dd class="font-mono text-xs text-gray-600">{{ $visit->user->email }}</dd>
                </div>
                @endif
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Waktu Registrasi Akun</dt>
                    <dd class="text-gray-700">
                        {{ $visit->user->created_at ? $visit->user->created_at->translatedFormat('d M Y, H:i') : '-' }}
                    </dd>
                </div>

                @php
                    $members = $visit->group_members ?? ($visit->user->group_members ?? []);
                @endphp
                @if(!empty($members) && count($members) > 0)
                <div class="pt-3.5 mt-2 border-t border-gray-100">
                    <dt class="text-xs font-bold text-emerald-800 uppercase tracking-wider mb-2 flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <span>👥</span> Daftar Anggota Regu / Rombongan
                        </span>
                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full text-[10px] font-bold">
                            {{ count($members) }} Anggota Tambahan
                        </span>
                    </dt>
                    <dd class="space-y-1.5 pt-1">
                        <div class="flex items-center gap-2 px-3 py-2 bg-emerald-50/70 rounded-xl text-xs text-emerald-950 border border-emerald-100">
                            <span class="w-5 h-5 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-[10px]">1</span>
                            <span class="font-bold">{{ $visit->user->name ?? 'Ketua Regu' }}</span>
                            <span class="ml-auto text-[10px] bg-emerald-200/70 text-emerald-900 font-bold px-2 py-0.5 rounded-md">Ketua / Pemandu (HP)</span>
                        </div>
                        @foreach($members as $idx => $memberName)
                            <div class="flex items-center gap-2 px-3 py-2 bg-gray-50 rounded-xl text-xs text-gray-800 border border-gray-100">
                                <span class="w-5 h-5 rounded-full bg-gray-200 text-gray-700 flex items-center justify-center font-bold text-[10px]">{{ $idx + 2 }}</span>
                                <span class="font-medium">{{ $memberName }}</span>
                                <span class="ml-auto text-[10px] text-gray-400 font-medium">Anggota Regu</span>
                            </div>
                        @endforeach
                    </dd>
                </div>
                @endif
            </dl>
        </div>

        <!-- KARTU 2: DETAIL JALUR RUTE & GERBANG -->
        <div class="bg-white rounded-2xl p-6 shadow-xs border border-gray-100">
            <div class="flex items-center gap-3 pb-4 mb-4 border-b border-gray-100">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-lg">🌿</div>
                <div>
                    <h3 class="text-base font-bold text-gray-900">Jalur & Rute Kunjungan</h3>
                    <p class="text-xs text-gray-500">Informasi gerbang masuk dan rute yang dipilih</p>
                </div>
            </div>

            <dl class="space-y-3.5 text-sm">
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Gerbang Masuk</dt>
                    <dd class="font-semibold text-gray-900">
                        {{ $visit->gate->name ?? 'Gerbang Utama' }} 
                        <span class="font-mono text-xs text-gray-400">({{ $visit->gate->code ?? 'GT-01' }})</span>
                    </dd>
                </div>
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Nama Jalur Rute</dt>
                    <dd class="font-bold text-gray-900 flex items-center gap-1.5">
                        @if($visit->route && $visit->route->code === 'R-MANCING')
                            <span class="text-amber-700">🎣 {{ $visit->route->name }}</span>
                        @else
                            <span>{{ $visit->route->name ?? 'Belum Pilih Rute' }}</span>
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Karakteristik / Tipe</dt>
                    <dd>
                        @if($visit->route && $visit->route->code === 'R-MANCING')
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                Khusus Pemancing (Durasi Santai 8-12 Jam)
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                Kategori: {{ ucfirst($visit->route->category ?? 'Wisata') }} ({{ ucfirst($visit->route->difficulty ?? 'Mudah') }})
                            </span>
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Panjang Lintasan</dt>
                    <dd class="font-medium text-gray-800">±{{ $visit->route->distance_m ?? 0 }} meter</dd>
                </div>
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Estimasi Durasi Standar</dt>
                    <dd class="font-medium text-gray-800">
                        {{ $visit->route && $visit->route->code === 'R-MANCING' ? 'Fleksibel (4 - 8 Jam)' : ('±' . ($visit->route->est_minutes ?? 40) . ' menit') }}
                    </dd>
                </div>
                <div class="flex justify-between items-center py-1">
                    <dt class="text-gray-500">Jarak Telah Dilalui (GPS)</dt>
                    <dd class="font-mono font-semibold text-emerald-700">{{ number_format($visit->distance_m ?? 0) }} meter</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- KARTU KHUSUS: REKAP JAM TRACKING PENGUNJUNG HARI INI (TIKET HARIAN) -->
    @if(isset($sameDaySessions) && $sameDaySessions->count() > 0)
    <div class="bg-white rounded-2xl p-6 shadow-xs border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-lg">🎟️</div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-base font-bold text-gray-900">Rekap Jam Tracking Pengunjung Hari Ini</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                            Tiket Kunjungan Harian ({{ $sameDaySessions->count() }} Sesi Jalur)
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Daftar seluruh jalur yang dijelajahi oleh {{ $visit->user->name ?? 'pengunjung ini' }} pada tanggal {{ $visit->checked_in_at ? \Carbon\Carbon::parse($visit->checked_in_at)->translatedFormat('d F Y') : 'hari ini' }}
                    </p>
                </div>
            </div>
            <div class="text-xs text-gray-500 font-medium">
                Total Rombongan: <strong class="text-gray-800">{{ $visit->party_size ?? 1 }} Orang</strong> (Data Tidak Diduplikasi)
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ min($sameDaySessions->count(), 3) }} gap-4">
            @foreach($sameDaySessions as $idx => $s)
                @php
                    $isCurrent = $s->id === $visit->id;
                    $sStart = $s->checked_in_at ? \Carbon\Carbon::parse($s->checked_in_at) : null;
                    $sEnd = $s->ended_at ? \Carbon\Carbon::parse($s->ended_at) : null;
                    $sDuration = '-';
                    if ($sStart && $sEnd) {
                        $diffM = $sStart->diffInMinutes($sEnd);
                        $sDuration = floor($diffM / 60) > 0 ? floor($diffM / 60) . 'j ' . ($diffM % 60) . 'm' : $diffM . ' mnt';
                    } elseif ($sStart && in_array($s->status, ['checked_in', 'in_progress'])) {
                        $sDuration = $sStart->diffInMinutes(now()) . ' mnt (Sedang Berjalan)';
                    }
                @endphp
                <div class="rounded-xl p-4 border transition-all {{ $isCurrent ? 'bg-emerald-50/60 border-emerald-300 ring-2 ring-emerald-400/30' : 'bg-gray-50/80 border-gray-200 hover:bg-gray-100/70' }}">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $isCurrent ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                            Jalur #{{ $idx + 1 }}
                        </span>
                        @if($isCurrent)
                            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md border border-emerald-200">
                                Sesi Sedang Dilihat
                            </span>
                        @else
                            <a href="{{ route('admin.visits.show', $s->uuid) }}" class="text-[11px] font-semibold text-emerald-700 hover:underline flex items-center gap-0.5">
                                <span>Lihat Sesi</span>
                                <span>&rarr;</span>
                            </a>
                        @endif
                    </div>

                    <h4 class="font-bold text-sm text-gray-900 truncate">
                        {{ $s->route->name ?? 'Belum Pilih Rute' }}
                    </h4>
                    <p class="text-[11px] font-medium text-emerald-700 mt-0.5 truncate">
                        Tujuan: {{ $s->visitPurpose?->name ?? $visit->user?->visitPurpose?->name ?? 'Wisata Umum' }}
                    </p>

                    <div class="mt-3 space-y-1.5 text-xs text-gray-600">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Jam Masuk (Mulai):</span>
                            <span class="font-bold text-gray-800">{{ $sStart ? $sStart->format('H:i') . ' WIB' : '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Jam Selesai (Keluar):</span>
                            <span class="font-bold text-gray-800">{{ $sEnd ? $sEnd->format('H:i') . ' WIB' : ($s->status === 'in_progress' ? 'Sedang Menjelajah' : '-') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Durasi:</span>
                            <span class="font-semibold text-gray-700">{{ $sDuration }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Jarak Tempuh:</span>
                            <span class="font-semibold text-gray-700">{{ number_format($s->distance_m ?? 0) }} m</span>
                        </div>
                    </div>

                    <div class="mt-3 pt-2 border-t border-gray-200/60 flex items-center justify-between text-[11px]">
                        <span class="text-gray-500">Status:</span>
                        @if($s->status === 'completed')
                            <span class="font-bold text-green-700">✅ Selesai</span>
                        @elseif($s->status === 'in_progress')
                            <span class="font-bold text-emerald-600 animate-pulse">🧭 Sedang Menjelajah</span>
                        @else
                            <span class="font-bold text-yellow-700">🟡 Check-in</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- KARTU 3: CATATAN WAKTU & TIMELINE AKTIVITAS -->
    <div class="bg-white rounded-2xl p-6 shadow-xs border border-gray-100">
        <div class="flex items-center gap-3 pb-4 mb-6 border-b border-gray-100">
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center font-bold text-lg">📅</div>
            <div>
                <h3 class="text-base font-bold text-gray-900">Catatan Waktu & Kronologi Aktivitas</h3>
                <p class="text-xs text-gray-500">Riwayat tahapan perjalanan pengunjung di kawasan hutan mangrove</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="p-4 bg-slate-50 rounded-xl border border-gray-200/80">
                <span class="text-xs text-gray-500 font-semibold block uppercase tracking-wider mb-1">1. Check-In Gerbang</span>
                <p class="text-sm font-bold text-gray-800">
                    {{ $visit->checked_in_at ? \Carbon\Carbon::parse($visit->checked_in_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i:s') . ' WIB' : '-' }}
                </p>
                <p class="text-[11px] text-gray-500 mt-1">Status tiket masuk divalidasi</p>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-gray-200/80">
                <span class="text-xs text-gray-500 font-semibold block uppercase tracking-wider mb-1">2. Mulai Masuk Rute</span>
                <p class="text-sm font-bold text-gray-800">
                    {{ $visit->started_at ? \Carbon\Carbon::parse($visit->started_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i:s') . ' WIB' : 'Belum Memulai Rute' }}
                </p>
                <p class="text-[11px] text-gray-500 mt-1">Navigasi titian kayu diaktifkan</p>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-gray-200/80">
                <span class="text-xs text-gray-500 font-semibold block uppercase tracking-wider mb-1">3. Checkout / Selesai</span>
                <p class="text-sm font-bold text-gray-800">
                    {{ $visit->ended_at ? \Carbon\Carbon::parse($visit->ended_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i:s') . ' WIB' : 'Masih Berada di Kawasan' }}
                </p>
                <p class="text-[11px] text-gray-500 mt-1">
                    {{ $visit->ended_at ? 'Pengunjung telah meninggalkan kawasan' : 'Aktif terpantau' }}
                </p>
            </div>
        </div>

        <!-- Timeline Visual -->
        <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-emerald-200">
            <!-- Event 1 -->
            <div class="relative flex items-start gap-4">
                <span class="w-5 h-5 rounded-full bg-emerald-500 border-4 border-white shadow-xs -ml-[25px] mt-0.5 flex-shrink-0"></span>
                <div>
                    <h4 class="text-sm font-bold text-gray-900">Registrasi Pengunjung</h4>
                    <p class="text-xs text-gray-500">
                        Pengunjung mendaftarkan akun di aplikasi: <strong>{{ $visit->user->name ?? 'Wisatawan' }}</strong> 
                        ({{ $visit->user->created_at ? $visit->user->created_at->diffForHumans() : '-' }})
                    </p>
                </div>
            </div>

            <!-- Event 2 -->
            <div class="relative flex items-start gap-4">
                <span class="w-5 h-5 rounded-full bg-emerald-500 border-4 border-white shadow-xs -ml-[25px] mt-0.5 flex-shrink-0"></span>
                <div>
                    <h4 class="text-sm font-bold text-gray-900">Scan QR Code Gerbang Masuk (Check-In)</h4>
                    <p class="text-xs text-gray-500">
                        Tiket gerbang berhasil dipindai di loket gerbang masuk <strong>{{ $visit->gate->name ?? 'Gerbang Utama' }}</strong>. 
                        {{ $visit->checked_in_at ? \Carbon\Carbon::parse($visit->checked_in_at)->timezone('Asia/Jakarta')->translatedFormat('H:i:s WIB') : '' }}
                    </p>
                </div>
            </div>

            <!-- Event 3 -->
            @if($visit->started_at)
            <div class="relative flex items-start gap-4">
                <span class="w-5 h-5 rounded-full bg-emerald-500 border-4 border-white shadow-xs -ml-[25px] mt-0.5 flex-shrink-0"></span>
                <div>
                    <h4 class="text-sm font-bold text-gray-900">Memilih Jalur & Memulai Eksplorasi</h4>
                    <p class="text-xs text-gray-500">
                        Pengunjung memilih <strong>{{ $visit->route->name ?? 'Jalur Tracking' }}</strong>. GPS Peta Live mulai merekam pergerakan.
                    </p>
                </div>
            </div>
            @endif

            <!-- Event 4: Selesai atau Masih Berjalan -->
            @if($visit->ended_at)
            <div class="relative flex items-start gap-4">
                <span class="w-5 h-5 rounded-full bg-blue-500 border-4 border-white shadow-xs -ml-[25px] mt-0.5 flex-shrink-0"></span>
                <div>
                    <h4 class="text-sm font-bold text-gray-900">Kunjungan Selesai (Checkout)</h4>
                    <p class="text-xs text-gray-500">
                        Pengunjung mengakhiri sesi kunjungan. Total durasi berada di kawasan: <strong>{{ $durationFormatted }}</strong>.
                    </p>
                </div>
            </div>
            @else
            <div class="relative flex items-start gap-4">
                <span class="w-5 h-5 rounded-full bg-amber-400 border-4 border-white shadow-xs -ml-[25px] mt-0.5 flex-shrink-0 animate-ping"></span>
                <div>
                    <h4 class="text-sm font-bold text-amber-800">Aktivitas Masih Berlangsung</h4>
                    <p class="text-xs text-gray-500">
                        Pengunjung saat ini masih berada di area tracking mangrove. Durasi berjalan: <strong>{{ $durationFormatted }}</strong>.
                    </p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function warnVisitorShow(uuid, name) {
        const defaultMsg = `Halo ${name}, waktu jelajah kawasan Anda telah selesai atau sistem mendeteksi Anda telah berada di luar area. Mohon segera selesaikan sesi kunjungan (Check-out) pada aplikasi Anda.`;
        const msg = prompt(`Kirim Peringatan Selesai Kunjungan ke HP "${name}":`, defaultMsg);
        if (msg === null) return;

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const res = await fetch(`/api/v1/admin/live/visits/${uuid}/warn`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                credentials: 'same-origin',
                body: JSON.stringify({ message: msg })
            });
            const data = await res.json();
            if (res.ok) {
                alert(`✅ Peringatan berhasil dikirim ke HP ${name}!`);
            } else {
                alert(data.message || 'Gagal mengirimkan peringatan.');
            }
        } catch (e) {
            console.error('Error warn visitor:', e);
            alert('Terjadi kesalahan jaringan.');
        }
    }

    async function forceCheckoutVisitorShow(uuid, name) {
        if (!confirm(`⚠️ PERHATIAN: Apakah Anda yakin ingin mematikan (Check-out paksa) sesi kunjungan "${name}"?\n\nSesi di HP pengunjung akan langsung dihentikan dan statusnya diubah menjadi selesai.`)) {
            return;
        }

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const res = await fetch(`/api/v1/admin/live/visits/${uuid}/force-checkout`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                credentials: 'same-origin'
            });
            const data = await res.json();
            if (res.ok) {
                alert(`✅ Sesi kunjungan "${name}" berhasil dinonaktifkan (Check-out paksa)!`);
                window.location.reload();
            } else {
                alert(data.message || 'Gagal mematikan sesi kunjungan.');
            }
        } catch (e) {
            console.error('Error force checkout:', e);
            alert('Terjadi kesalahan jaringan.');
        }
    }
</script>
@endpush
