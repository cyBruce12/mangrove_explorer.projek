/**
 * draw.js - Menggunakan Terra Draw untuk menggambar rute/POI di peta admin.
 * Digunakan saat Admin mengedit atau membuat rute baru.
 */

import { getAdminMap } from './map.js';

let terraDraw = null;

/**
 * Mengaktifkan mode menggambar garis (LineString) untuk rute.
 */
export async function enableRouteDrawing(onFinish) {
    const map = getAdminMap();
    if (!map) return;

    // Muat Terra Draw dari CDN
    const { TerraDraw, TerraDrawLineStringMode } = await import('https://cdn.jsdelivr.net/npm/terra-draw@1.0.0/dist/terra-draw.esm.js');
    const { TerraDrawMapLibreGLAdapter } = await import('https://cdn.jsdelivr.net/npm/terra-draw-maplibre-gl-adapter@1.0.0/dist/terra-draw-maplibre-gl-adapter.esm.js');

    terraDraw = new TerraDraw({
        adapter: new TerraDrawMapLibreGLAdapter({ map }),
        modes: [new TerraDrawLineStringMode()],
    });

    terraDraw.start();
    terraDraw.setMode('linestring');

    terraDraw.on('finish', (id) => {
        const feature = terraDraw.getSnapshot().find(f => f.id === id);
        if (feature && onFinish) {
            onFinish(feature.geometry);
        }
        terraDraw.setMode('static'); // Matikan mode menggambar
    });
}

/**
 * Menghentikan mode menggambar.
 */
export function disableDrawing() {
    if (terraDraw) {
        terraDraw.stop();
        terraDraw = null;
    }
}