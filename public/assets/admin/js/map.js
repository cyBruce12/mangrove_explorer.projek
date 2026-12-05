/**
 * map.js - Inisialisasi peta dasar untuk Admin.
 * Menggunakan MapLibre GL JS dan PMTiles (self-hosted).
 */

let map = null;

export function initAdminMap(containerId, options = {}) {
    return new Promise((resolve) => {
        map = new maplibregl.Map({
            container: containerId,
            style: {
                version: 8,
                sources: {
                    // Untuk produksi, ganti dengan tile PMTiles self-hosted
                    osm: {
                        type: 'raster',
                        tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
                        tileSize: 256,
                        attribution: '&copy; OpenStreetMap'
                    }
                },
                layers: [
                    { id: 'osm', type: 'raster', source: 'osm' }
                ]
            },
            center: options.center || [106.8, -6.6],
            zoom: options.zoom || 14,
        });

        map.on('load', () => {
            // Tambahkan kontrol navigasi
            map.addControl(new maplibregl.NavigationControl(), 'top-right');
            map.addControl(new maplibregl.ScaleControl(), 'bottom-left');
            
            resolve(map);
        });
    });
}

export function getAdminMap() {
    return map;
}

/**
 * Menambahkan layer GeoJSON (untuk rute atau POI).
 */
export function addGeoJsonLayer(layerId, geojson, color = '#2E7D32') {
    if (!map) return;

    // Hapus layer lama jika ada
    if (map.getSource(layerId)) {
        map.removeLayer(`${layerId}-line`);
        map.removeSource(layerId);
    }

    map.addSource(layerId, {
        type: 'geojson',
        data: geojson,
    });

    map.addLayer({
        id: `${layerId}-line`,
        type: 'line',
        source: layerId,
        layout: { 'line-join': 'round', 'line-cap': 'round' },
        paint: {
            'line-color': color,
            'line-width': 4,
            'line-opacity': 0.8,
        },
    });
}