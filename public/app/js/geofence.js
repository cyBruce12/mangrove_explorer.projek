// geofence.js - Menghitung jarak ke POI dan memicu konten edukasi

/**
 * Menghitung jarak (meter) antara dua koordinat (Haversine).
 */
function haversine(lat1, lng1, lat2, lng2) {
    const R = 6371000; // Radius bumi (meter)
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
              Math.sin(dLng/2) * Math.sin(dLng/2);
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

/**
 * Cek apakah user berada dalam radius salah satu POI.
 * @param {Object} currentPos - {lat, lng}
 * @param {Array} pois - [{id, code, name, lat, lng, radius_m, content}]
 * @returns {Object|null} POI terdekat yang berada dalam radius, atau null
 */
export function checkGeofence(currentPos, pois) {
    for (const poi of pois) {
        const distance = haversine(currentPos.lat, currentPos.lng, poi.lat, poi.lng);
        if (distance <= poi.radius_m) {
            return { ...poi, distance_m: Math.round(distance) };
        }
    }
    return null;
}

/**
 * Menampilkan konten POI saat pengunjung masuk radius.
 */
export function showPoiContent(poi) {
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.7); z-index: 999; display: flex;
        justify-content: center; align-items: center; padding: 20px;
    `;
    modal.innerHTML = `
        <div style="background: white; border-radius: 12px; padding: 24px; max-width: 400px; width: 100%;">
            <h2 style="margin-top: 0; color: #2E7D32;">${poi.name}</h2>
            <p style="color: #666; font-size: 14px;">📍 ${poi.distance_m}m dari posisi Anda</p>
            <p>${poi.content || 'Konten edukasi sedang dimuat...'}</p>
            <button onclick="this.closest('div').parentElement.remove()" 
                    style="background: #2E7D32; color: white; border: none; padding: 10px 20px; border-radius: 6px; width: 100%; margin-top: 16px;">
                Tutup
            </button>
        </div>
    `;
    document.body.appendChild(modal);
}