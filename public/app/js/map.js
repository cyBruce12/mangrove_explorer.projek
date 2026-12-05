// public/app/js/map.js
import { addToQueue } from './db.js';

let map;

export function initMap(containerId, routeGeoJson = null) {
    return new Promise((resolve) => {
        const startPoint = routeGeoJson ? routeGeoJson.geometry.coordinates[0] : [102.082856, 1.488776];

        map = new maplibregl.Map({
            container: containerId,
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
            center: startPoint,
            zoom: 17,
            maxZoom: 20,
            pitch: 0,
            attributionControl: false
        });

        map.on('load', () => {
            if (routeGeoJson) {
                map.addSource('route', { type: 'geojson', data: routeGeoJson });

                map.addLayer({
                    id: 'route-outline', type: 'line', source: 'route',
                    layout: { 'line-join': 'round', 'line-cap': 'round' },
                    paint: { 'line-color': '#ffffff', 'line-width': 9, 'line-opacity': 0.8 }
                });

                map.addLayer({
                    id: 'route-line', type: 'line', source: 'route',
                    layout: { 'line-join': 'round', 'line-cap': 'round' },
                    paint: { 'line-color': '#4ade80', 'line-width': 6 }
                });

                const coords = routeGeoJson.geometry.coordinates;
                const endPoint = coords[coords.length - 1];
                const elEnd = document.createElement('div');

                elEnd.innerHTML = `
                    <div style="width: 26px; height: 26px; background: #ef4444; border: 2px solid white; border-radius: 50%; display: flex; justify-content: center; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.5);">
                        <svg style="width: 14px; height: 14px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path></svg>
                    </div>
                `;
                new maplibregl.Marker(elEnd).setLngLat(endPoint).addTo(map);
            }
            resolve(map);
        });
    });
}

/**
 * Catat dan kirim lokasi pengguna ke IndexedDB dan server
 */
export async function recordLocation(lat, lng, accuracy = 10, speed = 0) {
    window.currentUserLocation = { lat, lng };

    const uuid = crypto.randomUUID();
    const data = {
        client_uid: uuid,
        client_uuid: uuid,
        lat: lat,
        lng: lng,
        accuracy_m: accuracy,
        speed_mps: speed,
        recorded_at: new Date().toISOString()
    };

    if (typeof addToQueue === 'function') {
        try {
            await addToQueue('location', data);
            if (typeof window.triggerQuickSync === 'function') {
                window.triggerQuickSync();
            }
        } catch (e) {
            console.error("Gagal menyimpan lokasi ke antrean:", e);
        }
    }
}

export function startTrackingGPS() {
    if (!navigator.geolocation) {
        console.warn("Browser tidak mendukung GPS.");
        return;
    }

    navigator.geolocation.watchPosition(
        (position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            recordLocation(lat, lng, position.coords.accuracy, position.coords.speed || 0);
        },
        (error) => {
            console.warn("GPS watchPosition notice:", error.message);
        },
        { enableHighAccuracy: true, maximumAge: 2000, timeout: 5000 }
    );
}
