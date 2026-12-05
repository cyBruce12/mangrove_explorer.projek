// sync.js - Sinkronisasi antrean offline ke server

import { getQueue, clearQueue } from './db.js';
import { getToken } from './api.js';

let isSyncing = false;

export async function syncOfflineData() {
    if (!navigator.onLine || isSyncing) return;

    const queue = await getQueue();
    if (!queue || queue.length === 0) return;

    // Ambil visit_uid dari localStorage
    const visitUid = localStorage.getItem('active_visit_uuid');
    if (!visitUid) return;

    const token = getToken();
    if (!token) return;

    isSyncing = true;

    // Kelompokkan berdasarkan tipe dan pastikan format sesuai ekspektasi SyncRequest
    const locations = queue.filter(q => q.type === 'location').map(q => {
        const id = q.client_uid || q.data?.client_uid || q.data?.client_uuid;
        return {
            client_uid: id,
            client_uuid: id,
            lat: Number(q.data?.lat),
            lng: Number(q.data?.lng),
            accuracy_m: q.data?.accuracy_m || 10,
            speed_mps: q.data?.speed_mps || 0,
            recorded_at: q.data?.recorded_at || new Date().toISOString()
        };
    });

    const poiVisits = queue.filter(q => q.type === 'poi_visit').map(q => {
        const id = q.client_uid || q.data?.client_uid || q.data?.client_uuid;
        return {
            client_uid: id,
            client_uuid: id,
            poi_code: q.data?.poi_code,
            visited_at: q.data?.visited_at || new Date().toISOString()
        };
    });

    if (locations.length === 0 && poiVisits.length === 0) {
        isSyncing = false;
        return;
    }

    const payload = {
        visit_uid: visitUid,
        locations: locations,
        poi_visits: poiVisits,
    };

    try {
        const response = await fetch('/api/v1/sync', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify(payload)
        });

        if (response.ok) {
            const acceptedUids = queue.map(q => q.client_uid);
            await clearQueue(acceptedUids);
            console.log('✅ Sinkronisasi berhasil:', acceptedUids.length, 'item terkirim.');
        } else {
            const errData = await response.json();
            console.warn('⚠️ Sinkronisasi ditolak server:', errData);
        }
    } catch (e) {
        console.error('❌ Sinkronisasi gagal:', e);
    } finally {
        isSyncing = false;
    }
}

export async function sendLivePing() {
    const visitUid = localStorage.getItem('active_visit_uuid');
    const token = getToken();
    if (!visitUid || !token || !navigator.onLine) return;

    const lat = window.currentUserLocation?.lat || 1.488907;
    const lng = window.currentUserLocation?.lng || 102.083226;

    const dummyUuid = crypto.randomUUID();
    const payload = {
        visit_uid: visitUid,
        locations: [{
            client_uid: dummyUuid,
            client_uuid: dummyUuid,
            lat: Number(lat),
            lng: Number(lng),
            accuracy_m: 10,
            speed_mps: 0,
            recorded_at: new Date().toISOString()
        }],
        poi_visits: []
    };

    try {
        await fetch('/api/v1/sync', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify(payload)
        });
    } catch (e) {
        // Silent ping
    }
}

// Jalankan otomatis setiap 4 detik agar perubahan online/offline real-time tanpa jeda lama
setInterval(syncOfflineData, 4000);
// Ping sinyal hidup setiap 4 detik jika sesi aktif & perangkat sedang online
setInterval(() => {
    if (localStorage.getItem('active_visit_uuid') && navigator.onLine) {
        sendLivePing();
    }
}, 4000);

window.addEventListener('online', () => {
    console.info('📡 Sinyal internet aktif kembali. Menghubungkan ulang ke pemantauan admin...');
    syncOfflineData();
    sendLivePing();
});

window.triggerQuickSync = () => {
    syncOfflineData();
    sendLivePing();
};
