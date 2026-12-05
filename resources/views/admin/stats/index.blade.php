@extends('admin.layout')

@section('title', 'Statistik & Rekapan Kunjungan')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="p-2 bg-emerald-100 text-emerald-700 rounded-xl">📊</span>
                Statistik & Rekapan Kunjungan
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Analisis data penjelajahan ekowisata, total volume pengunjung, tren rute, dan rekapitulasi lengkap.
            </p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <!-- Dropdown Pilihan Format Unduhan Rekap -->
            <div class="relative" id="exportDropdownWrapper">
                <button type="button" onclick="toggleExportMenu()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold shadow-sm transition hover:shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>Unduh Rekap</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="exportDropdownMenu" class="hidden absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-30">
                    <div class="px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-gray-400 border-b border-gray-100">Pilih Format Dokumen</div>
                    <a href="{{ route('admin.stats.export', array_merge(request()->all(), ['format' => 'xlsx'])) }}"
                       onclick="closeExportMenu()"
                       class="flex items-center gap-3 px-4 py-2.5 hover:bg-emerald-50 transition text-xs text-gray-700">
                        <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">📊</span>
                        <div>
                            <p class="font-bold text-gray-800">Excel (.xlsx)</p>
                            <p class="text-[10px] text-gray-500">Tabel rapi &amp; kolom terukur</p>
                        </div>
                    </a>
                    <a href="{{ route('admin.stats.export', array_merge(request()->all(), ['format' => 'docx'])) }}"
                       onclick="closeExportMenu()"
                       class="flex items-center gap-3 px-4 py-2.5 hover:bg-blue-50 transition text-xs text-gray-700">
                        <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-bold">📄</span>
                        <div>
                            <p class="font-bold text-gray-800">Word (.docx)</p>
                            <p class="text-[10px] text-gray-500">Laporan formal landscape</p>
                        </div>
                    </a>
                    <a href="{{ route('admin.stats.export', array_merge(request()->all(), ['format' => 'pdf'])) }}"
                       onclick="closeExportMenu()"
                       class="flex items-center gap-3 px-4 py-2.5 hover:bg-rose-50 transition text-xs text-gray-700">
                        <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center font-bold">📕</span>
                        <div>
                            <p class="font-bold text-gray-800">PDF (.pdf)</p>
                            <p class="text-[10px] text-gray-500">Dokumen siap cetak &amp; arsip</p>
                        </div>
                    </a>
                    <a href="{{ route('admin.stats.export', array_merge(request()->all(), ['format' => 'csv'])) }}"
                       onclick="closeExportMenu()"
                       class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 transition text-xs text-gray-700 border-t border-gray-100 mt-1">
                        <span class="w-7 h-7 rounded-lg bg-gray-100 text-gray-700 flex items-center justify-center font-bold">🧾</span>
                        <div>
                            <p class="font-bold text-gray-800">CSV (.csv)</p>
                            <p class="text-[10px] text-gray-500">Data mentah universal</p>
                        </div>
                    </a>
                </div>
            </div>

            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-xl text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- Filter Form Card -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-gray-100">
        <form method="GET" action="{{ route('admin.stats') }}" id="filterForm" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Tanggal Mulai -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Dari Tanggal</label>
                    <input type="date" name="date_from" id="dateFromInput" value="{{ $dateFrom }}" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                </div>

                <!-- Tanggal Sampai -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Sampai Tanggal</label>
                    <input type="date" name="date_to" id="dateToInput" value="{{ $dateTo }}" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                </div>

                <!-- Pilihan Rute -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Pilihan Rute</label>
                    <select name="route_id" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                        <option value="">Semua Rute</option>
                        @foreach($availableRoutes as $r)
                            <option value="{{ $r->id }}" {{ $routeId == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Kunjungan -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Status Kunjungan</label>
                    <select name="status" class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                        <option value="">Semua Status</option>
                        <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>Menjelajah</option>
                        <option value="checked_in" {{ $status === 'checked_in' ? 'selected' : '' }}>Check-In</option>
                    </select>
                </div>

                <!-- Cari Pengunjung / Instansi -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Cari Pengunjung / Asal</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Nama / Asal Kota..." class="w-full text-xs sm:text-sm border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 py-2 pl-8 pr-3">
                        <svg class="w-4 h-4 text-gray-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Preset Buttons & Submit -->
            <div class="flex flex-wrap items-center justify-between pt-2 border-t border-gray-100 gap-2">
                <div class="flex items-center gap-1.5 flex-wrap text-xs">
                    <span class="text-gray-400 font-medium">Rentang Cepat:</span>
                    <button type="button" onclick="setPreset('today')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-gray-700 transition">Hari Ini</button>
                    <button type="button" onclick="setPreset('7days')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-gray-700 transition">7 Hari</button>
                    <button type="button" onclick="setPreset('30days')" class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-semibold rounded-lg hover:bg-emerald-100 transition">30 Hari</button>
                    <button type="button" onclick="setPreset('thisMonth')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 rounded-lg text-gray-700 transition">Bulan Ini</button>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.stats') }}" class="px-3.5 py-1.5 text-xs text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium transition">Reset</a>
                    <button type="submit" class="px-4 py-1.5 text-xs bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-semibold shadow-sm transition">Terapkan Filter</button>
                </div>
            </div>
        </form>
    </div>

    <!-- 4 KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Pengunjung & Sesi -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Pengunjung</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ number_format($totalVisitors) }} <span class="text-sm font-normal text-gray-500">Jiwa</span></h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl font-bold">
                    👥
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between text-xs text-gray-500">
                <span>Dari <strong>{{ number_format($totalSessions) }}</strong> sesi registrasi</span>
                <span class="text-emerald-600 font-semibold">{{ $totalSessions > 0 ? round($totalVisitors / $totalSessions, 1) : 0 }} org/sesi</span>
            </div>
        </div>

        <!-- Card 2: Selesai vs Aktif -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kunjungan Selesai</p>
                    <h3 class="text-3xl font-extrabold text-emerald-600 mt-1">{{ number_format($totalCompleted) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-xl font-bold">
                    ✅
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between text-xs text-gray-500">
                <span>Sedang aktif: <strong class="text-amber-600">{{ number_format($totalActive) }}</strong></span>
                <span class="font-semibold text-gray-700">{{ $totalSessions > 0 ? round(($totalCompleted / $totalSessions) * 100) : 0 }}% Selesai</span>
            </div>
        </div>

        <!-- Card 3: Rata-rata Durasi -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Rata-Rata Durasi</p>
                    <h3 class="text-3xl font-extrabold text-blue-600 mt-1">{{ $avgDurationMinutes }} <span class="text-sm font-normal text-gray-500">Menit</span></h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold">
                    ⏱️
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between text-xs text-gray-500">
                <span>Total jarak jelajah:</span>
                <strong class="text-blue-700 font-semibold">{{ $totalDistanceKm }} Km</strong>
            </div>
        </div>

        <!-- Card 4: SOS & Insiden Darurat -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Insiden SOS</p>
                    <h3 class="text-3xl font-extrabold {{ $totalSos > 0 ? 'text-red-500' : 'text-gray-800' }} mt-1">{{ number_format($totalSos) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl {{ $totalSos > 0 ? 'bg-red-50 text-red-500' : 'bg-gray-100 text-gray-500' }} flex items-center justify-center text-xl font-bold">
                    🚨
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between text-xs text-gray-500">
                <span>Status respon darurat:</span>
                <span class="{{ $totalSos > 0 ? 'text-red-600 font-semibold' : 'text-emerald-600 font-semibold' }}">
                    {{ $totalSos > 0 ? 'Terekam Ranger' : 'Kawasan Aman' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Charts Row: Tren Harian & Distribusi Rute -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Grafik Tren Kunjungan Harian (2 Kolom) -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-gray-800">📈 Tren Kunjungan Harian</h3>
                    <p class="text-xs text-gray-500">Pergerakan jumlah sesi dan jiwa pengunjung selama periode terpilih</p>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Total Jiwa</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span> Sesi</span>
                </div>
            </div>
            <div class="h-64 sm:h-72 w-full">
                <canvas id="dailyTrendChart"></canvas>
            </div>
        </div>

        <!-- Distribusi Rute Terfavorit (1 Kolom) -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex flex-col">
            <h3 class="text-base font-bold text-gray-800 mb-1">🌿 Rute Terpopuler</h3>
            <p class="text-xs text-gray-500 mb-4">Distribusi minat penjelajah pada masing-masing jalur</p>

            <div class="space-y-4 flex-1">
                @forelse($routesPopularity as $route)
                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-semibold text-gray-700 flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $route['color'] }}"></span>
                                {{ $route['route_name'] }}
                            </span>
                            <span class="text-gray-500 font-medium">{{ $route['visitors'] }} jiwa ({{ $route['percentage'] }}%)</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                            <div class="h-2.5 rounded-full transition-all duration-500" style="width: {{ $route['percentage'] }}%; background-color: {{ $route['color'] }};"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-400 text-xs">
                        Belum ada data rute pada periode ini.
                    </div>
                @endforelse
            </div>

            <!-- Tujuan Kunjungan Breakdown -->
            <div class="pt-4 mt-4 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-600 mb-2">Tujuan Kunjungan:</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($purposeStats as $purpose)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs bg-gray-50 border border-gray-200 text-gray-700">
                            <span>{{ $purpose->name }}:</span>
                            <strong class="text-gray-900">{{ $purpose->visits_count }}</strong>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Rekapan Kunjungan Lengkap -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-gray-800">📋 Rekapan Daftar Kunjungan</h3>
                <p class="text-xs text-gray-500">Detail seluruh sesi kedatangan, anggota regu, durasi, dan catatan perjalanan</p>
            </div>
            <div class="text-xs text-gray-500">
                Menampilkan <strong>{{ $visits->firstItem() ?? 0 }}-{{ $visits->lastItem() ?? 0 }}</strong> dari <strong>{{ $visits->total() }}</strong> total data
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-max text-xs sm:text-sm">
                <thead class="bg-gray-50/80 border-b border-gray-200 text-[11px] uppercase text-gray-500 font-semibold tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5">Waktu Check-In</th>
                        <th class="px-5 py-3.5">Pengunjung / Rombongan</th>
                        <th class="px-5 py-3.5">Asal & Instansi</th>
                        <th class="px-5 py-3.5">Tujuan & Rute</th>
                        <th class="px-5 py-3.5">Durasi & Jarak</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($visits as $visit)
                        @php
                            $members = $visit->group_members ?? $visit->user?->group_members ?? [];
                            $partySize = $visit->party_size ?? 1;
                            $startTime = $visit->checked_in_at ? \Carbon\Carbon::parse($visit->checked_in_at)->timezone('Asia/Jakarta') : null;
                            $endTime = $visit->ended_at ? \Carbon\Carbon::parse($visit->ended_at)->timezone('Asia/Jakarta') : null;
                            $durationText = '-';
                            if ($startTime && $endTime) {
                                $mins = $startTime->diffInMinutes($endTime);
                                $durationText = floor($mins / 60) > 0 ? floor($mins / 60) . 'j ' . ($mins % 60) . 'm' : $mins . ' mnt';
                            } elseif ($startTime && in_array($visit->status, ['checked_in', 'in_progress'])) {
                                $mins = $startTime->diffInMinutes(now()->timezone('Asia/Jakarta'));
                                $durationText = $mins . ' mnt (Aktif)';
                            }
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            <!-- Waktu Check-In & Tracking -->
                            <td class="px-5 py-4 text-gray-600">
                                <div class="font-medium text-gray-800">
                                    {{ $startTime ? $startTime->translatedFormat('d M Y') : '-' }}
                                </div>
                                <div class="text-[11px] text-gray-600 font-medium mt-0.5">
                                    Masuk: <span class="font-semibold text-gray-800">{{ $startTime ? $startTime->format('H:i') : '-' }} WIB</span>
                                </div>
                                @if($endTime)
                                    <div class="text-[11px] text-gray-400">
                                        Keluar: {{ $endTime->format('H:i') }} WIB
                                    </div>
                                @endif
                            </td>

                            <!-- Pengunjung & Regu -->
                            <td class="px-5 py-4">
                                <div class="font-bold text-gray-900 flex items-center gap-1.5">
                                    <span>{{ $visit->user->name ?? 'Pengunjung' }}</span>
                                    @if($partySize > 1)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            👥 {{ $partySize }} Orang
                                        </span>
                                    @endif
                                </div>
                                @if(is_array($members) && count($members) > 0)
                                    <div class="text-[11px] text-gray-500 mt-1 max-w-xs truncate" title="{{ implode(', ', $members) }}">
                                        <span class="font-medium text-emerald-700">Anggota:</span> {{ implode(', ', $members) }}
                                    </div>
                                @endif
                            </td>

                            <!-- Asal & Instansi -->
                            <td class="px-5 py-4 text-gray-600">
                                <div class="font-medium text-gray-800">{{ $visit->user->origin_city ?? '-' }}</div>
                                <div class="text-[11px] text-gray-400">{{ $visit->user->organization ?? '-' }}</div>
                            </td>

                            <!-- Tujuan & Rute -->
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-800 flex items-center gap-1.5 flex-wrap">
                                    @if($visit->route && $visit->route->code === 'R-MANCING')
                                        <span class="text-amber-800 font-semibold">🎣 {{ $visit->route->name }}</span>
                                    @else
                                        <span>{{ $visit->route->name ?? 'Belum Pilih Rute' }}</span>
                                    @endif

                                    @if($visit->day_route_sequence > 1)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200" title="Penjelajahan rute lanjutan pada hari yang sama (Tiket Harian)">
                                            Jalur ke-{{ $visit->day_route_sequence }} (Lanjutan)
                                        </span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-gray-500 mt-0.5">
                                    {{ $visit->visitPurpose?->name ?? $visit->user?->visitPurpose?->name ?? 'Wisata Umum' }}
                                </div>
                            </td>

                            <!-- Durasi & Jarak -->
                            <td class="px-5 py-4 text-gray-600">
                                <div class="font-semibold text-gray-800">{{ $durationText }}</div>
                                <div class="text-[11px] text-gray-400">{{ number_format($visit->distance_m ?? 0) }} meter</div>
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4">
                                @if($visit->status === 'completed')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Selesai
                                    </span>
                                @elseif($visit->status === 'in_progress')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Menjelajah
                                    </span>
                                @elseif($visit->status === 'checked_in')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Check-In
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600">
                                        {{ ucfirst($visit->status) }}
                                    </span>
                                @endif

                                @if($visit->sosEvents->count() > 0)
                                    <span class="block mt-1 text-[10px] text-red-600 font-bold">⚠️ Ada Panggilan SOS</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.visits.show', $visit->uuid) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-lg text-xs transition">
                                    <span>Detail</span>
                                    <span>&rarr;</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-400 text-xs">
                                Tidak ada data kunjungan ditemukan untuk filter tanggal dan kriteria ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($visits->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $visits->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Inisialisasi Grafik Tren Kunjungan Harian
    const ctx = document.getElementById('dailyTrendChart').getContext('2d');
    const chartLabels = {!! json_encode($chartLabels) !!};
    const chartSessions = {!! json_encode($chartSessions) !!};
    const chartVisitors = {!! json_encode($chartVisitors) !!};

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: 'Total Jiwa Pengunjung',
                    data: chartVisitors,
                    backgroundColor: 'rgba(16, 185, 129, 0.85)',
                    borderColor: '#10b981',
                    borderWidth: 1,
                    borderRadius: 6,
                    order: 2,
                },
                {
                    label: 'Sesi Check-In',
                    data: chartSessions,
                    type: 'line',
                    borderColor: '#3b82f6',
                    backgroundColor: '#3b82f6',
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.3,
                    order: 1,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    backgroundColor: '#1f2937',
                    titleColor: '#fff',
                    bodyColor: '#e5e7eb',
                    padding: 10,
                    cornerRadius: 8,
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: { size: 10 }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        font: { size: 10 }
                    },
                    grid: {
                        color: 'rgba(243, 244, 246, 1)'
                    }
                }
            }
        }
    });

    // Helper untuk tombol preset tanggal
    function setPreset(type) {
        const today = new Date();
        const formatDate = (d) => d.toISOString().split('T')[0];

        let fromDate = new Date();
        let toDate = new Date();

        if (type === 'today') {
            fromDate = today;
            toDate = today;
        } else if (type === '7days') {
            fromDate.setDate(today.getDate() - 6);
            toDate = today;
        } else if (type === '30days') {
            fromDate.setDate(today.getDate() - 29);
            toDate = today;
        } else if (type === 'thisMonth') {
            fromDate = new Date(today.getFullYear(), today.getMonth(), 1);
            toDate = today;
        }

        document.getElementById('dateFromInput').value = formatDate(fromDate);
        document.getElementById('dateToInput').value = formatDate(toDate);
        document.getElementById('filterForm').submit();
    }

    function toggleExportMenu() {
        const menu = document.getElementById('exportDropdownMenu');
        if (menu) menu.classList.toggle('hidden');
    }

    function closeExportMenu() {
        const menu = document.getElementById('exportDropdownMenu');
        if (menu) menu.classList.add('hidden');
    }

    document.addEventListener('click', function(e) {
        const wrap = document.getElementById('exportDropdownWrapper');
        const menu = document.getElementById('exportDropdownMenu');
        if (wrap && menu && !wrap.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
</script>
@endpush
