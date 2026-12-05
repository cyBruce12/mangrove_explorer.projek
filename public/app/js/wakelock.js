// wakelock.js - Screen Wake Lock API

let wakeLock = null;

/**
 * Meminta izin agar layar tetap menyala.
 * Harus dipanggil setelah interaksi user (misal: tekan tombol Mulai Navigasi).
 */
export async function requestWakeLock() {
    if (!('wakeLock' in navigator)) {
        console.warn('Screen Wake Lock tidak didukung di browser ini.');
        return false;
    }

    try {
        wakeLock = await navigator.wakeLock.request('screen');
        console.log('Wake Lock aktif - layar akan tetap menyala.');

        // Re-acquire jika tab kembali aktif
        document.addEventListener('visibilitychange', async () => {
            if (wakeLock !== null && document.visibilityState === 'visible') {
                wakeLock = await navigator.wakeLock.request('screen');
            }
        });

        return true;
    } catch (err) {
        console.error('Gagal mengaktifkan Wake Lock:', err);
        return false;
    }
}

/**
 * Melepas Wake Lock saat navigasi selesai.
 */
export function releaseWakeLock() {
    if (wakeLock) {
        wakeLock.release();
        wakeLock = null;
        console.log('Wake Lock dilepas.');
    }
}