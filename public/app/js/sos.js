// sos.js - Tombol darurat SOS dengan hitung mundur

let sosTimer = null;
let countdown = 5;

/**
 * Mulai hitung mundur SOS.
 * @param {Function} onConfirm - Callback saat hitung mundur selesai
 * @param {Function} onCancel - Callback jika dibatalkan
 */
export function startSosCountdown(onConfirm, onCancel) {
    if (sosTimer) return; // Cegah duplikasi

    countdown = 5;
    const overlay = document.createElement('div');
    overlay.id = 'sos-overlay';
    overlay.style.cssText = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(211,47,47,0.95); z-index: 9999;
        display: flex; flex-direction: column; justify-content: center;
        align-items: center; color: white; font-family: sans-serif;
    `;
    overlay.innerHTML = `
        <h1 style="font-size: 48px; margin: 0;" id="sos-countdown">5</h1>
        <p style="font-size: 18px; margin: 16px 0;">Mengirim SOS dalam...</p>
        <button id="sos-cancel" style="background: white; color: #D32F2F; border: none; 
                padding: 16px 32px; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer;">
            BATALKAN
        </button>
    `;
    document.body.appendChild(overlay);

    const countdownEl = document.getElementById('sos-countdown');
    const cancelBtn = document.getElementById('sos-cancel');

    cancelBtn.onclick = () => {
        clearInterval(sosTimer);
        sosTimer = null;
        overlay.remove();
        if (onCancel) onCancel();
    };

    sosTimer = setInterval(() => {
        countdown--;
        countdownEl.textContent = countdown;

        if (countdown <= 0) {
            clearInterval(sosTimer);
            sosTimer = null;
            overlay.remove();
            if (onConfirm) onConfirm();
        }
    }, 1000);
}