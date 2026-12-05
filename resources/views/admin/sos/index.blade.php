@extends('admin.layout')

@section('title', 'Peringatan SOS Darurat')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-100 text-red-600 rounded-xl flex items-center justify-center text-xl">
                    🚨
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Peringatan SOS Darurat</h1>
                    <p class="text-xs text-gray-500 mt-0.5">Pemantauan sinyal darurat dari pengunjung secara real-time</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 px-3 py-1.5 rounded-full text-xs font-semibold border border-red-200">
                <span class="w-2 h-2 bg-red-500 rounded-full animate-ping"></span>
                Monitoring Aktif
            </span>
            <button onclick="fetchSos()" class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition" title="Refresh">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </button>
        </div>
    </div>

    <!-- Alert Banner jika ada SOS Open -->
    <div id="sos-banner" class="hidden bg-gradient-to-r from-red-600 to-rose-600 text-white p-4 rounded-2xl shadow-lg shadow-red-200 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-xl animate-bounce">
                ⚠️
            </div>
            <div>
                <h4 class="font-bold text-sm">PERHATIAN: Terdapat Panggilan Darurat Aktif!</h4>
                <p class="text-xs text-red-100" id="sos-banner-text">Segera kirimkan petugas ranger ke lokasi koordinat.</p>
            </div>
        </div>
        <a href="#sos-list" class="bg-white text-red-600 text-xs font-bold px-4 py-2 rounded-xl hover:bg-red-50 transition shadow">
            Lihat Detail
        </a>
    </div>

    <!-- Filter Tab -->
    <div class="flex border-b border-gray-200 gap-4 text-sm font-medium text-gray-500">
        <button onclick="filterSos('all')" id="tab-all" class="sos-tab pb-3 border-b-2 border-red-600 text-red-600 font-semibold">
            Semua (<span id="count-all">0</span>)
        </button>
        <button onclick="filterSos('open')" id="tab-open" class="sos-tab pb-3 border-b-2 border-transparent hover:text-gray-700">
            Perlu Ditangani (<span id="count-open">0</span>)
        </button>
        <button onclick="filterSos('resolved')" id="tab-resolved" class="sos-tab pb-3 border-b-2 border-transparent hover:text-gray-700">
            Selesai (<span id="count-resolved">0</span>)
        </button>
    </div>

    <!-- List SOS -->
    <div id="sos-list" class="space-y-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <p class="text-sm font-medium">Memuat data SOS...</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let allSosData = [];
    let currentFilter = 'all';

    const categoryNames = {
        'injury': 'Cedera Medis',
        'lost': 'Tersesat',
        'tidal': 'Air Pasang',
        'other': 'Darurat Lainnya'
    };

    const categoryBadges = {
        'injury': 'bg-red-100 text-red-700 border-red-200',
        'lost': 'bg-amber-100 text-amber-700 border-amber-200',
        'tidal': 'bg-blue-100 text-blue-700 border-blue-200',
        'other': 'bg-purple-100 text-purple-700 border-purple-200'
    };

    async function fetchSos() {
        try {
            const res = await fetch('/admin/api/sos', {
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });
            const json = await res.json();
            
            if (json.success) {
                allSosData = json.data || [];
                updateCounts();
                renderSos();
            }
        } catch (e) {
            console.error("Gagal mengambil data SOS:", e);
        }
    }

    function updateCounts() {
        const total = allSosData.length;
        const open = allSosData.filter(s => s.status === 'open' || s.status === 'dispatched').length;
        const resolved = allSosData.filter(s => s.status === 'resolved' || s.status === 'false_alarm').length;

        document.getElementById('count-all').textContent = total;
        document.getElementById('count-open').textContent = open;
        document.getElementById('count-resolved').textContent = resolved;

        const banner = document.getElementById('sos-banner');
        if (open > 0) {
            banner.classList.remove('hidden');
            document.getElementById('sos-banner-text').textContent = `Terdapat ${open} panggilan SOS darurat yang membutuhkan respons cepat ranger!`;
        } else {
            banner.classList.add('hidden');
        }
    }

    function filterSos(filter) {
        currentFilter = filter;
        document.querySelectorAll('.sos-tab').forEach(t => {
            t.className = 'sos-tab pb-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700';
        });
        const activeTab = document.getElementById(`tab-${filter}`);
        if (activeTab) {
            activeTab.className = 'sos-tab pb-3 border-b-2 border-red-600 text-red-600 font-semibold';
        }
        renderSos();
    }

    function renderSos() {
        const list = document.getElementById('sos-list');
        let filtered = allSosData;

        if (currentFilter === 'open') {
            filtered = allSosData.filter(s => s.status === 'open' || s.status === 'dispatched');
        } else if (currentFilter === 'resolved') {
            filtered = allSosData.filter(s => s.status === 'resolved' || s.status === 'false_alarm');
        }

        if (filtered.length === 0) {
            list.innerHTML = `
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                    <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 text-2xl">
                        🛡️
                    </div>
                    <h3 class="font-bold text-gray-800 text-base">Tidak Ada Panggilan SOS</h3>
                    <p class="text-xs text-gray-500 mt-1">Semua pengunjung dalam kondisi aman dan terkendali.</p>
                </div>
            `;
            return;
        }

        list.innerHTML = filtered.map(s => {
            const isOpen = s.status === 'open';
            const isDispatched = s.status === 'dispatched';
            const isResolved = s.status === 'resolved';

            let statusBadge = '';
            if (isOpen) {
                statusBadge = '<span class="bg-red-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider animate-pulse">Butuh Bantuan Segera</span>';
            } else if (isDispatched) {
                statusBadge = '<span class="bg-amber-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Petugas Dikirim</span>';
            } else {
                statusBadge = '<span class="bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Terselesaikan</span>';
            }

            const catLabel = categoryNames[s.category] || 'Bantuan Darurat';
            const catBadge = categoryBadges[s.category] || 'bg-gray-100 text-gray-700';

            const timeStr = s.triggered_at ? new Date(s.triggered_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) : '-';
            const hasCoords = s.lat && s.lng;

            return `
                <div class="bg-white rounded-2xl shadow-sm border ${isOpen ? 'border-red-200 ring-2 ring-red-100' : 'border-gray-100'} p-5 transition hover:shadow-md">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0 ${isOpen ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-500'}">
                                ${isOpen ? '🚨' : (isDispatched ? '🏃' : '✅')}
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <h3 class="font-bold text-gray-800 text-base">${s.user_name}</h3>
                                    ${statusBadge}
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded border ${catBadge}">${catLabel}</span>
                                </div>
                                <p class="text-xs text-gray-500 mb-2">${s.message || 'Pengunjung menekan tombol darurat SOS'}</p>
                                <div class="flex flex-wrap items-center gap-4 text-xs text-gray-400">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        ${timeStr}
                                    </span>
                                    ${hasCoords ? `
                                        <span class="flex items-center gap-1 text-emerald-700 font-medium">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                            [${Number(s.lat).toFixed(5)}, ${Number(s.lng).toFixed(5)}]
                                        </span>
                                    ` : ''}
                                    ${s.visit_uuid ? `<span class="text-gray-400 font-mono text-[11px]">Sesi: ${s.visit_uuid.substring(0,8)}...</span>` : ''}
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 self-end md:self-center flex-shrink-0">
                            ${hasCoords ? `
                                <a href="/admin/live-tracking" class="px-3.5 py-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-xl text-xs font-semibold transition flex items-center gap-1.5 border border-emerald-200">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                                    Cek di Peta
                                </a>
                            ` : ''}

                            ${isOpen ? `
                                <button onclick="updateSos(${s.id}, 'dispatch')" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-semibold transition shadow-sm flex items-center gap-1">
                                    🏃 Kirim Petugas
                                </button>
                                <button onclick="updateSos(${s.id}, 'resolve')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold transition shadow-sm flex items-center gap-1">
                                    ✅ Selesai
                                </button>
                            ` : (isDispatched ? `
                                <button onclick="updateSos(${s.id}, 'resolve')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold transition shadow-sm flex items-center gap-1">
                                    ✅ Tandai Selesai
                                </button>
                            ` : `
                                <span class="text-xs text-gray-400 font-medium px-3 py-1.5 bg-gray-50 rounded-xl border border-gray-200">
                                    Selesai Ditangani
                                </span>
                            `)}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    async function updateSos(id, action) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        try {
            const res = await fetch(`/admin/api/sos/${id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                credentials: 'same-origin',
                body: JSON.stringify({ action })
            });
            const data = await res.json();
            if (res.ok && data.success) {
                // Refresh data langsung
                await fetchSos();
            } else {
                alert(data.message || 'Gagal memperbarui status SOS');
            }
        } catch (e) {
            console.error("Gagal mengupdate SOS:", e);
        }
    }

    fetchSos();
    setInterval(fetchSos, 3000); // Polling setiap 3 detik
</script>
@endpush
