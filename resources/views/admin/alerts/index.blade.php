@extends('admin.layout')

@section('title', 'Peringatan & Notifikasi Sistem')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center text-xl">
                ⚠️
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-800">Daftar Peringatan & Alerts</h1>
                <p class="text-xs text-gray-500 mt-0.5">Semua peringatan sistem dan notifikasi darurat kawasan</p>
            </div>
        </div>
        <button onclick="fetchAlerts()" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg transition flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            Refresh
        </button>
    </div>

    <div id="alerts-list" class="space-y-3">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center text-gray-400">
            <p class="text-sm">Memuat daftar peringatan...</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function fetchAlerts() {
    try {
        const res = await fetch('/admin/api/alerts', {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin'
        });
        const json = await res.json();
        const list = document.getElementById('alerts-list');
        
        if (!json.data || json.data.length === 0) {
            list.innerHTML = `
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 text-2xl">
                        ✅
                    </div>
                    <h3 class="font-bold text-gray-800 text-sm">Semua Sistem Normal</h3>
                    <p class="text-xs text-gray-500 mt-1">Tidak ada peringatan atau gangguan aktif saat ini.</p>
                </div>
            `;
            return;
        }

        list.innerHTML = json.data.map(a => {
            const isCritical = a.severity === 'critical';
            return `
                <div class="bg-white rounded-2xl shadow-sm border ${isCritical ? 'border-red-200 ring-2 ring-red-50' : 'border-gray-100'} p-5 transition hover:shadow-md">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg flex-shrink-0 ${isCritical ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-600'}">
                            ${isCritical ? '🚨' : '⚠️'}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="font-bold text-gray-800 text-sm">${a.title}</h3>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase ${isCritical ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700'}">${a.severity ?? 'Warning'}</span>
                            </div>
                            <p class="text-xs text-gray-600">${a.message}</p>
                            <span class="text-[10px] text-gray-400 mt-2 block">${a.created_at ? new Date(a.created_at).toLocaleString('id-ID') : '-'}</span>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    } catch (e) {
        console.error("Gagal memuat alert:", e);
    }
}
fetchAlerts();
</script>
@endpush
