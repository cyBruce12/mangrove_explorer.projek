// scanner.js - Real-time QR Code Scanner using Html5Qrcode

export class QrScanner {
    constructor() {
        this.html5QrCode = null;
        this.isScanning = false;
        this.isStarting = false;
        this.isProcessingScan = false;
        this.availableCameras = [];
        this.currentCameraIndex = 0;
        this.isTorchOn = false;
        this.hasTorchCapability = false;
    }

    // Ekstraksi kode gerbang atau token dinamis dari raw text QR
    extractGateCode(raw) {
        if (!raw) return '';
        const text = String(raw).trim();

        // Cek jika format JSON
        if (text.startsWith('{') && text.endsWith('}')) {
            try {
                const data = JSON.parse(text);
                const val = data.qr_token || data.token || data.code || data.gate || data.gate_code;
                if (val) return String(val).trim().toUpperCase();
            } catch (e) {}
        }

        // Cek jika format URL (e.g. https://domain.com/check-in?code=...)
        try {
            if (text.startsWith('http://') || text.startsWith('https://')) {
                const url = new URL(text);
                const param = url.searchParams.get('token') ||
                             url.searchParams.get('code') || 
                             url.searchParams.get('qr_token') || 
                             url.searchParams.get('gate') ||
                             url.searchParams.get('gate_code');
                if (param) return param.trim().toUpperCase();

                const parts = url.pathname.split('/').filter(Boolean);
                if (parts.length > 0) {
                    const last = parts[parts.length - 1];
                    return last.toUpperCase();
                }
            }
        } catch (e) {}

        // Kembalikan token utuh tanpa dipotong
        return text.toUpperCase();
    }

    // Mainkan nada beep / chime konfirmasi saat berhasil scan
    playSuccessSound() {
        try {
            const AudioContext = window.AudioContext || window.webkitAudioContext;
            if (!AudioContext) return;
            const ctx = new AudioContext();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.type = 'sine';
            // Nada D5 lalu A5
            osc.frequency.setValueAtTime(587.33, ctx.currentTime);
            osc.frequency.setValueAtTime(880, ctx.currentTime + 0.08);

            gain.gain.setValueAtTime(0.2, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.25);

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.start();
            osc.stop(ctx.currentTime + 0.25);
        } catch (e) {
            // Audio context tidak didukung atau terblokir kebijakan browser
        }
    }

    // Update status badge UI
    updateStatus(message, isLive = true) {
        const textEl = document.getElementById('scanner-status-text');
        const badgeEl = document.getElementById('scanner-status-badge');
        if (textEl) textEl.textContent = message;
        if (badgeEl) {
            if (isLive) {
                badgeEl.classList.remove('border-rose-500/40', 'text-rose-300');
                badgeEl.classList.add('border-emerald-500/30', 'text-emerald-300');
            } else {
                badgeEl.classList.remove('border-emerald-500/30', 'text-emerald-300');
                badgeEl.classList.add('border-rose-500/40', 'text-rose-300');
            }
        }
    }

    // Inisialisasi dan jalankan scanner kamera
    async start() {
        if (this.isScanning || this.isStarting) return;
        this.isStarting = true;
        this.isProcessingScan = false;

        const errBox = document.getElementById('scanner-error-indicator');
        const successBox = document.getElementById('scanner-success-indicator');
        const laser = document.getElementById('scanner-laser');
        const brackets = document.querySelectorAll('.scanner-bracket');
        const fallbackBg = document.getElementById('scanner-bg-fallback');

        if (errBox) errBox.classList.add('hidden');
        if (successBox) successBox.classList.add('hidden');
        if (laser) laser.classList.remove('hidden');
        brackets.forEach(b => {
            b.classList.remove('border-rose-400');
            b.classList.add('border-emerald-400');
        });

        this.updateStatus('Mengaktifkan kamera...');

        // Pastikan pustaka Html5Qrcode tersedia
        if (typeof Html5Qrcode === 'undefined') {
            console.error('Html5Qrcode library not loaded.');
            this.showError('Pustaka pemindai belum siap. Silakan muat ulang halaman.');
            this.isStarting = false;
            return;
        }

        try {
            if (!this.html5QrCode) {
                this.html5QrCode = new Html5Qrcode("qr-reader");
            }

            // Dapatkan daftar kamera yang tersedia
            try {
                this.availableCameras = await Html5Qrcode.getCameras();
                const flipBtn = document.getElementById('btn-flip-camera');
                if (flipBtn) {
                    if (this.availableCameras && this.availableCameras.length > 1) {
                        flipBtn.classList.remove('hidden');
                    } else {
                        flipBtn.classList.add('hidden');
                    }
                }
            } catch (camErr) {
                console.warn('Gagal membaca list kamera:', camErr);
            }

            const qrConfig = {
                fps: 15,
                disableFlip: false
            };

            // Jalankan kamera: utamakan facingMode "environment" (kamera belakang)
            let cameraConfig = { facingMode: "environment" };
            if (this.availableCameras.length > 0 && this.currentCameraIndex < this.availableCameras.length) {
                cameraConfig = this.availableCameras[this.currentCameraIndex].id;
            }

            await this.html5QrCode.start(
                cameraConfig,
                qrConfig,
                (decodedText, decodedResult) => this.onScanSuccess(decodedText, decodedResult),
                (errorMessage) => {
                    // Frame error diabaikan
                }
            );

            this.isScanning = true;
            this.isStarting = false;
            this.updateStatus('Kamera Aktif — Arahkan ke Layar Admin');

            if (fallbackBg) {
                fallbackBg.classList.add('opacity-0');
            }

            // Refresh list kamera setelah kamera aktif untuk memastikan izin perangkat terbuka
            try {
                const refreshedCameras = await Html5Qrcode.getCameras();
                if (refreshedCameras && refreshedCameras.length > 0) {
                    this.availableCameras = refreshedCameras;
                }
                const flipBtn = document.getElementById('btn-flip-camera');
                if (flipBtn) {
                    if (this.availableCameras && this.availableCameras.length > 1) {
                        flipBtn.classList.remove('hidden');
                    } else {
                        flipBtn.classList.add('hidden');
                    }
                }
            } catch (camErr) {}

            // Cek apakah perangkat mendukung Torch (Senter)
            this.checkTorchCapability();

        } catch (err) {
            console.error('Camera start error:', err);
            this.isStarting = false;
            this.isScanning = false;

            if (this.availableCameras.length > 0 && typeof cameraConfig === 'object') {
                try {
                    await this.html5QrCode.start(
                        this.availableCameras[0].id,
                        qrConfig,
                        (decodedText, decodedResult) => this.onScanSuccess(decodedText, decodedResult),
                        () => {}
                    );
                    this.isScanning = true;
                    this.updateStatus('Kamera Aktif — Arahkan ke Layar Admin');
                    if (fallbackBg) fallbackBg.classList.add('opacity-0');
                    return;
                } catch (retryErr) {
                    console.error('Retry camera error:', retryErr);
                }
            }

            let msg = 'Izin kamera tidak diberikan atau perangkat kamera tidak ditemukan.';
            if (err?.name === 'NotAllowedError') {
                msg = 'Izin akses kamera ditolak. Harap izinkan kamera di setelan browser.';
            } else if (err?.name === 'NotFoundError') {
                msg = 'Kamera tidak ditemukan pada perangkat ini.';
            } else if (location.protocol !== 'https:' && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                msg = 'Akses kamera membutuhkan HTTPS atau konfigurasi browser secure origin.';
            }
            this.showError(msg);
        }
    }

    // Tampilkan pesan error pada viewfinder
    showError(msg) {
        this.updateStatus('Kamera Tidak Aktif', false);
        const errBox = document.getElementById('scanner-error-indicator');
        const errText = document.getElementById('scanner-error-text');
        const laser = document.getElementById('scanner-laser');
        const brackets = document.querySelectorAll('.scanner-bracket');
        const fallbackBg = document.getElementById('scanner-bg-fallback');

        if (errBox) errBox.classList.remove('hidden');
        if (errText) errText.textContent = msg;
        if (laser) laser.classList.add('hidden');
        if (fallbackBg) fallbackBg.classList.remove('opacity-0');

        brackets.forEach(b => {
            b.classList.remove('border-emerald-400');
            b.classList.add('border-rose-400');
        });
    }

    // Hentikan pemindaian dan matikan kamera
    async stop() {
        this.isStarting = false;
        if (!this.html5QrCode) return;

        try {
            if (this.isScanning) {
                await this.html5QrCode.stop();
                this.isScanning = false;
            }
        } catch (e) {
            console.warn('Error saat menghentikan scanner:', e);
            this.isScanning = false;
        }

        const fallbackBg = document.getElementById('scanner-bg-fallback');
        if (fallbackBg) fallbackBg.classList.remove('opacity-0');

        const torchBtn = document.getElementById('btn-torch-toggle');
        if (torchBtn) torchBtn.classList.add('hidden');
        this.isTorchOn = false;
    }

    // Ganti kamera depan / belakang
    async switchCamera() {
        if (this.availableCameras.length <= 1) return;
        this.currentCameraIndex = (this.currentCameraIndex + 1) % this.availableCameras.length;
        await this.stop();
        await this.start();
    }

    // Cek ketersediaan fitur Senter / Flash
    checkTorchCapability() {
        try {
            const torchBtn = document.getElementById('btn-torch-toggle');
            if (!torchBtn) return;

            const videoElem = document.querySelector('#qr-reader video');
            if (videoElem && videoElem.srcObject) {
                const track = videoElem.srcObject.getVideoTracks()[0];
                if (track) {
                    const capabilities = track.getCapabilities ? track.getCapabilities() : {};
                    if (capabilities.torch) {
                        this.hasTorchCapability = true;
                        torchBtn.classList.remove('hidden');
                        return;
                    }
                }
            }
            torchBtn.classList.add('hidden');
        } catch (e) {}
    }

    // Toggle Senter
    async toggleTorch() {
        try {
            const videoElem = document.querySelector('#qr-reader video');
            if (!videoElem || !videoElem.srcObject) return;
            const track = videoElem.srcObject.getVideoTracks()[0];
            if (!track) return;

            this.isTorchOn = !this.isTorchOn;
            await track.applyConstraints({
                advanced: [{ torch: this.isTorchOn }]
            });

            const torchBtn = document.getElementById('btn-torch-toggle');
            if (torchBtn) {
                torchBtn.classList.toggle('bg-amber-400/30', this.isTorchOn);
            }
        } catch (e) {
            console.warn('Gagal mengubah status senter:', e);
        }
    }

    // Handler ketika QR berhasil terdeteksi kamera
    async onScanSuccess(decodedText, decodedResult) {
        if (this.isProcessingScan) return;
        this.isProcessingScan = true;

        const gateToken = this.extractGateCode(decodedText);
        console.log('✅ QR Code Scanned:', decodedText, '=> Extracted Token:', gateToken);

        // Feedback audio dan getaran
        this.playSuccessSound();
        if (navigator.vibrate) {
            try { navigator.vibrate([100, 50, 100]); } catch (e) {}
        }

        // Tampilkan animasi visual sukses pada viewfinder
        const successBox = document.getElementById('scanner-success-indicator');
        const codeDisplay = document.getElementById('scanned-code-display');
        const laser = document.getElementById('scanner-laser');
        const box = document.getElementById('scanner-box');

        if (successBox) successBox.classList.remove('hidden');
        if (codeDisplay) codeDisplay.textContent = `Kode: ${gateToken}`;
        if (laser) laser.classList.add('hidden');
        if (box) {
            box.classList.add('ring-4', 'ring-emerald-400', 'bg-emerald-950/40');
        }

        this.updateStatus(`QR Terdeteksi: ${gateToken}! Memproses check-in...`);

        // Hentikan kamera segera agar hardware kamera tertutup rapi
        await this.stop();

        // Panggil endpoint check-in backend
        if (window.app && typeof window.app.checkIn === 'function') {
            try {
                await window.app.checkIn(gateToken);
            } catch (err) {
                console.error("Check-in error:", err);
                this.isProcessingScan = false;
                setTimeout(() => {
                    if (document.getElementById('screen-scan').classList.contains('active')) {
                        this.start();
                    }
                }, 2000);
            }
        }
    }

    // Input manual kode jika kamera bermasalah atau testing
    promptManualInput() {
        const input = prompt('Masukkan Kode QR yang tertera pada layar Dashboard Admin:', '');
        if (input && input.trim() !== '') {
            const cleanToken = this.extractGateCode(input);
            this.stop();
            if (window.app && typeof window.app.checkIn === 'function') {
                window.app.checkIn(cleanToken);
            }
        }
    }
}
