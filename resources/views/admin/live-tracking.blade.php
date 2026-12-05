@extends('admin.layout')

@section('title', 'Peta Live Tracking')

@section('content')
<div class="h-[calc(100vh-140px)] flex flex-col -m-6">
    <!-- Top Bar -->
    <div class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between z-10">
        <div class="flex items-center gap-3 flex-wrap">
            <h1 class="text-lg font-bold text-gray-800">📍 Peta Live Tracking Pengunjung</h1>
            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold border border-emerald-200">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <span id="active-count-badge">0 Pengunjung Aktif</span>
            </span>
            <span id="offline-count-badge" class="hidden inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 px-3 py-1 rounded-full text-xs font-bold border border-amber-300">
                <span>📡</span>
                <span id="offline-count-text">0 Mode Offline</span>
            </span>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="pollVisits()" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium rounded-lg transition flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Perbarui
            </button>
            <button onclick="fitAllMarkers()" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium rounded-lg transition flex items-center gap-1.5 shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                Fokus Semua
            </button>
        </div>
    </div>

    <!-- Main Container: Sidebar + Map -->
    <div class="flex-1 flex overflow-hidden relative">
        <!-- Sidebar Daftar Pengunjung -->
        <div class="w-80 bg-white border-r border-gray-200 flex flex-col z-10 shadow-lg">
            <div class="p-3 border-b border-gray-100">
                <input type="text" id="search-visitor" placeholder="Cari nama pengunjung..." 
                       class="w-full px-3 py-2 text-xs border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-gray-50"
                       oninput="renderVisitorList()">
            </div>
            
            <div id="visitors-list-container" class="flex-1 overflow-y-auto p-3 space-y-2">
                <div class="text-center py-8 text-gray-400 text-xs">
                    Memuat data pengunjung...
                </div>
            </div>

            <!-- Footer Stats -->
            <div class="p-3 bg-gray-50 border-t border-gray-200 text-xs text-gray-500 flex justify-between">
                <span>Update otomatis: <strong class="text-emerald-700">Tiap 2 dtk (Live)</strong></span>
                <span id="last-update-time">-</span>
            </div>
        </div>

        <!-- Peta MapLibre -->
        <div class="flex-1 relative">
            <div id="map-live" style="width: 100%; height: 100%;"></div>

            <!-- Legend Overlay -->
            <div class="absolute bottom-6 right-6 bg-white/95 backdrop-blur-sm p-3.5 rounded-xl shadow-lg border border-gray-100 z-10 text-xs space-y-2">
                <p class="font-bold text-gray-800 text-[11px] uppercase tracking-wider mb-1">Status Pengunjung</p>
                <div class="flex items-center gap-2 text-gray-600">
                    <span class="w-3 h-3 rounded-full bg-emerald-500 border border-white shadow-sm inline-block"></span>
                    <span>Aktif / Online</span>
                </div>
                <div class="flex items-center gap-2 text-gray-600">
                    <span class="w-3 h-3 rounded-full bg-amber-500 border border-white shadow-sm inline-block"></span>
                    <span class="text-amber-700 font-semibold">📡 Mode Offline (Di Hutan)</span>
                </div>
                <div class="flex items-center gap-2 text-gray-600">
                    <span class="w-3 h-3 rounded-full bg-red-600 border border-white shadow-sm inline-block animate-ping"></span>
                    <span class="text-red-600 font-semibold">🚨 Butuh Bantuan (SOS)</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let map;
    let mapLoaded = false;
    const markers = {};
    let visitsData = [];

    document.addEventListener('DOMContentLoaded', function() {
        // Mulai polling real-time segera (tidak menunggu peta selesai loading tile)
        pollVisits();
        setInterval(pollVisits, 2000);

        if (typeof maplibregl === 'undefined') {
            console.warn("MapLibre gagal dimuat, namun daftar live pengunjung tetap berjalan.");
            return;
        }

        // Peta dibuat dengan citra satelit Kawasan Mangrove Dumai
        map = new maplibregl.Map({
            container: 'map-live',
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
            zoom: 17,
            pitch: 0,
            attributionControl: false
        });

        map.addControl(new maplibregl.NavigationControl(), 'top-right');

        map.on('load', function() {
            mapLoaded = true;
            // Marker gerbang utama (Titik Gazebo Pintu Masuk Wisata)
            const elGate = document.createElement('div');
            elGate.innerHTML = `<div style="width:28px;height:28px;background:#10b981;border:2px solid white;border-radius:50%;box-shadow:0 2px 6px rgba(0,0,0,0.4);display:flex;align-items:center;justify-content:center;font-size:13px;">🚪</div>`;
            new maplibregl.Marker(elGate)
                .setLngLat([102.082856, 1.488776])
                .setPopup(new maplibregl.Popup().setHTML('<strong>Gerbang Mangrove</strong><br>Pintu Masuk & Gazebo Wisata'))
                .addTo(map);

            if (visitsData.length > 0) {
                updateMarkers(visitsData);
            }
        });
    });

    function resolveOfflineState(data) {
        if (typeof data.seconds_since_seen === 'number') {
            return {
                diffSeconds: data.seconds_since_seen,
                isOffline: Boolean(data.is_offline ?? data.seconds_since_seen > 12)
            };
        }
        const lastSeenTime = data.last_seen_at ? new Date(data.last_seen_at).getTime() : 0;
        const diffSeconds = lastSeenTime ? Math.max(0, Math.floor((Date.now() - lastSeenTime) / 1000)) : 999;
        return { diffSeconds, isOffline: diffSeconds > 12 };
    }

    async function pollVisits() {
        try {
            const res = await fetch(`/api/v1/admin/live/visits?_t=${Date.now()}`, {
                method: 'GET',
                cache: 'no-store',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Cache-Control': 'no-cache, no-store'
                }
            });
            
            if (!res.ok) return;

            const json = await res.json();
            visitsData = json.data || json || [];

            if (map && mapLoaded) {
                updateMarkers(visitsData);
            }
            renderVisitorList();

            const offlineCount = visitsData.filter(v => resolveOfflineState(v).isOffline).length;
            const offlineBadge = document.getElementById('offline-count-badge');
            const offlineText = document.getElementById('offline-count-text');
            if (offlineBadge && offlineText) {
                if (offlineCount > 0) {
                    offlineText.textContent = `${offlineCount} Mode Offline`;
                    offlineBadge.classList.remove('hidden');
                } else {
                    offlineBadge.classList.add('hidden');
                }
            }

            document.getElementById('active-count-badge').textContent = `${visitsData.length} Pengunjung Aktif`;
            document.getElementById('last-update-time').textContent = new Date().toLocaleTimeString('id-ID');
        } catch (error) {
            console.error("Error Fetch Live Visits:", error);
        }
    }

    function updateMarkers(visits) {
        if (!map) return;
        const activeIds = new Set();

        visits.forEach(data => {
            const id = data.uuid || data.id;
            activeIds.add(id);

            const user_name = data.user_name || 'Pengunjung';
            const status = data.status || 'in_progress';
            const route_name = data.route_name || 'Jelajah';
            
            const lat = Number(data.position?.lat || data.lat);
            const lng = Number(data.position?.lng || data.lng);

            if (!lat || !lng) return;

            const { diffSeconds, isOffline } = resolveOfflineState(data);

            const isSos = (status === 'sos');
            const color = isSos ? '#dc2626' : (isOffline ? '#f59e0b' : '#10b981');
            const statusLabel = isSos 
                ? '🚨 BUTUH BANTUAN (SOS)' 
                : (isOffline ? `📡 Mode Offline (${diffSeconds > 60 ? Math.floor(diffSeconds/60) + ' mnt lalu' : diffSeconds + ' dtk lalu'})` : '🟢 Online (Realtime)');

            const popupHtml = `
                <div style="font-family: inherit; padding: 4px; min-width: 190px;">
                    <strong style="font-size: 13px; color: #1f2937;">${user_name}</strong>
                    <p style="margin: 3px 0 0; font-size: 11px; color: #6b7280;">Rute: ${route_name}</p>
                    <p style="margin: 2px 0 4px; font-size: 11px;">Status: <span style="font-weight: 700; color: ${color};">${statusLabel}</span></p>
                    ${isOffline ? `
                        <p style="margin: 0 0 8px; font-size: 10px; color: #92400e; background: #fef3c7; padding: 4px 6px; border-radius: 6px; line-height: 1.3;">
                            📡 Pengunjung berada di zona tanpa sinyal (Offline). GPS lokal perangkat tetap merekam dan jejak akan tersinkron saat sinyal kembali.
                        </p>
                    ` : '<div style="margin-bottom: 6px;"></div>'}
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <button onclick="showTrack('${id}')" style="background: #059669; color: white; border: none; padding: 4px 8px; border-radius: 6px; font-size: 10px; cursor: pointer; font-weight: 600;">📍 Lihat Jejak</button>
                        <button onclick="warnVisitor('${id}', '${user_name}')" style="background: #f59e0b; color: white; border: none; padding: 4px 8px; border-radius: 6px; font-size: 10px; cursor: pointer; font-weight: 600;">⚠️ Ingatkan Checkout</button>
                        <button onclick="forceCheckoutVisitor('${id}', '${user_name}')" style="background: #dc2626; color: white; border: none; padding: 4px 8px; border-radius: 6px; font-size: 10px; cursor: pointer; font-weight: 600;">🛑 Paksa Selesai</button>
                    </div>
                </div>
            `;

            if (markers[id]) {
                markers[id].marker.setLngLat([lng, lat]);
                const el = markers[id].element;
                el.style.background = color;
                el.style.boxShadow = isSos ? '0 0 16px #ef4444' : (isOffline ? '0 0 12px rgba(245,158,11,0.85)' : '0 0 8px rgba(16,185,129,0.8)');
                el.className = isSos ? 'animate-bounce' : (isOffline ? 'animate-pulse' : '');
                el.innerHTML = isSos ? '🚨' : (isOffline ? '📡' : '');
                el.title = `${user_name} - ${statusLabel}`;

                // Update popup konten secara langsung tanpa perlu refresh halaman
                if (markers[id].marker.getPopup()) {
                    markers[id].marker.getPopup().setHTML(popupHtml);
                }
            } else {
                const el = document.createElement('div');
                el.className = isSos ? 'animate-bounce' : (isOffline ? 'animate-pulse' : '');
                el.style.cssText = `
                    background: ${color};
                    width: 22px;
                    height: 22px;
                    border-radius: 50%;
                    border: 2px solid white;
                    box-shadow: ${isSos ? '0 0 16px #ef4444' : (isOffline ? '0 0 12px rgba(245,158,11,0.85)' : '0 0 8px rgba(16,185,129,0.8)')};
                    cursor: pointer;
                    transition: transform 0.3s, background 0.3s;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 10px;
                `;
                el.innerHTML = isSos ? '🚨' : (isOffline ? '📡' : '');
                el.title = `${user_name} - ${statusLabel}`;

                const popup = new maplibregl.Popup({ offset: 15 }).setHTML(popupHtml);

                const marker = new maplibregl.Marker({ element: el })
                    .setLngLat([lng, lat])
                    .setPopup(popup)
                    .addTo(map);

                markers[id] = { marker, element: el, lat, lng };
            }
        });

        // Hapus marker pengunjung yang sudah selesai/checkout
        Object.keys(markers).forEach(id => {
            if (!activeIds.has(id)) {
                markers[id].marker.remove();
                delete markers[id];
            }
        });
    }

    function renderVisitorList() {
        const container = document.getElementById('visitors-list-container');
        const search = document.getElementById('search-visitor').value.toLowerCase();

        const filtered = visitsData.filter(v => 
            (v.user_name || '').toLowerCase().includes(search) ||
            (v.route_name || '').toLowerCase().includes(search)
        );

        if (filtered.length === 0) {
            container.innerHTML = `
                <div class="text-center py-8 text-gray-400 text-xs">
                    ${visitsData.length === 0 ? 'Belum ada pengunjung aktif.' : 'Tidak ditemukan pengunjung yang cocok.'}
                </div>
            `;
            return;
        }

        container.innerHTML = filtered.map(v => {
            const id = v.uuid || v.id;
            const { diffSeconds, isOffline } = resolveOfflineState(v);
            const isSos = (v.status === 'sos');

            const lat = Number(v.position?.lat || v.lat);
            const lng = Number(v.position?.lng || v.lng);

            const borderBg = isSos 
                ? 'border-red-200 bg-red-50/50 hover:bg-red-50' 
                : (isOffline ? 'border-amber-200 bg-amber-50/40 hover:bg-amber-50/70' : 'border-gray-100 bg-white hover:bg-emerald-50/50');

            return `
                <div class="p-3 rounded-xl border ${borderBg} transition shadow-sm group">
                    <div class="flex items-center justify-between mb-1 cursor-pointer" onclick="focusVisitor('${id}', ${lng}, ${lat})">
                        <span class="font-bold text-xs text-gray-800 group-hover:text-emerald-700">${v.user_name}</span>
                        ${isSos ? `
                            <span class="text-[10px] font-bold bg-red-500 text-white px-2 py-0.5 rounded-full animate-pulse">SOS</span>
                        ` : (isOffline ? `
                            <span class="text-[9px] font-bold bg-amber-500 text-white px-2 py-0.5 rounded-full flex items-center gap-1">
                                <span>📡</span> Offline
                            </span>
                        ` : `
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        `)}
                    </div>
                    <p class="text-[11px] text-gray-500 truncate cursor-pointer" onclick="focusVisitor('${id}', ${lng}, ${lat})">
                        ${v.route_name}
                        ${isOffline ? `<span class="text-[10px] text-amber-700 font-medium block mt-0.5">Sinyal terputus (${diffSeconds > 60 ? Math.floor(diffSeconds/60) + 'm lalu' : diffSeconds + 's lalu'})</span>` : ''}
                    </p>
                    <div class="flex justify-between items-center mt-2 pt-2 border-t border-gray-100/60 text-[10px] text-gray-400">
                        <span>${lat ? `[${lat.toFixed(4)}, ${lng.toFixed(4)}]` : 'Lokasi: Membaca...'}</span>
                        <span class="text-emerald-600 font-medium cursor-pointer" onclick="focusVisitor('${id}', ${lng}, ${lat})">Fokus →</span>
                    </div>
                    <!-- Tombol Aksi Admin -->
                    <div class="flex items-center gap-1.5 mt-2.5 pt-2 border-t border-dashed border-gray-200">
                        <button onclick="warnVisitor('${id}', '${v.user_name}')" 
                                class="flex-1 py-1 px-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg text-[10px] font-bold transition flex items-center justify-center gap-1"
                                title="Beri peringatan ke HP pengunjung">
                            <span>⚠️ Ingatkan</span>
                        </button>
                        <button onclick="forceCheckoutVisitor('${id}', '${v.user_name}')" 
                                class="flex-1 py-1 px-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-[10px] font-bold transition flex items-center justify-center gap-1"
                                title="Paksa selesaikan kunjungan">
                            <span>🛑 Selesai</span>
                        </button>
                        <a href="/admin/visits/${id}" target="_blank"
                           class="py-1 px-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg text-[10px] font-medium transition"
                           title="Detail Kunjungan">
                            👁️
                        </a>
                    </div>
                </div>
            `;
        }).join('');
    }

    async function warnVisitor(uuid, name) {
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

    async function forceCheckoutVisitor(uuid, name) {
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
                pollVisits();
            } else {
                alert(data.message || 'Gagal mematikan sesi kunjungan.');
            }
        } catch (e) {
            console.error('Error force checkout:', e);
            alert('Terjadi kesalahan jaringan.');
        }
    }

    function focusVisitor(id, lng, lat) {
        if (!lng || !lat) return;
        map.flyTo({
            center: [lng, lat],
            zoom: 18,
            duration: 1200
        });
        if (markers[id]) {
            markers[id].marker.togglePopup();
        }
    }

    function fitAllMarkers() {
        const keys = Object.keys(markers);
        if (keys.length === 0) {
            map.flyTo({ center: [102.0824, 1.4876], zoom: 16 });
            return;
        }

        const bounds = new maplibregl.LngLatBounds();
        keys.forEach(id => {
            const pos = markers[id].marker.getLngLat();
            bounds.extend(pos);
        });
        map.fitBounds(bounds, { padding: 80, maxZoom: 18 });
    }

    async function showTrack(uuid) {
        try {
            const res = await fetch(`/api/v1/admin/live/visits/${uuid}/track`, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            const json = await res.json();
            const geojson = json.data || json;

            if (geojson && geojson.geometry && geojson.geometry.coordinates.length > 0) {
                if (map.getSource('track-' + uuid)) {
                    map.getSource('track-' + uuid).setData(geojson);
                } else {
                    map.addSource('track-' + uuid, { type: 'geojson', data: geojson });
                    map.addLayer({
                        id: 'line-' + uuid,
                        type: 'line',
                        source: 'track-' + uuid,
                        layout: { 'line-join': 'round', 'line-cap': 'round' },
                        paint: { 'line-color': '#f59e0b', 'line-width': 4, 'line-dasharray': [2, 2] }
                    });
                }
                alert('Jejak pengunjung berhasil ditampilkan di peta (garis oranye putus-putus).');
            } else {
                alert('Belum ada riwayat pergerakan yang tersimpan untuk pengunjung ini.');
            }
        } catch (e) {
            console.error("Error load track:", e);
        }
    }
</script>
@endpush
