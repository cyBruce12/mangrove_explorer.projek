// api.js - Komunikasi dengan Backend Laravel

import { initMap } from './map.js';

const API_BASE = '/api/v1';
let authToken = localStorage.getItem('mangrove_token') || null;

export function setToken(token) {
    authToken = token;
    localStorage.setItem('mangrove_token', token);
}

export function getToken() {
    return authToken;
}

async function request(endpoint, options = {}) {
    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'ngrok-skip-browser-warning': 'true',
        ...options.headers,
    };

    if (authToken) {
        headers['Authorization'] = `Bearer ${authToken}`;
    }

    try {
        const response = await fetch(`${API_BASE}${endpoint}`, {
            ...options,
            headers,
        });

        const data = await response.json();
        if (!response.ok) {
            const errorMsg = data.error?.message || data.message || JSON.stringify(data);
            throw new Error(`HTTP ${response.status}: ${errorMsg}`);
        }
        return data;
    } catch (error) {
        console.error('API Error Detail:', error);
        throw error;
    }
}

export class App {
    // ==========================================
    // 1. REGISTRASI
    // ==========================================
    async registerFromForm() {
        const nameEl = document.getElementById('reg-name');
        const originEl = document.getElementById('reg-origin');
        const orgEl = document.getElementById('reg-org');
        const purposeEl = document.getElementById('reg-purpose');
        
        const errName = document.getElementById('err-name');
        const errOrigin = document.getElementById('err-origin');
        const errOrg = document.getElementById('err-org');
        const errPurpose = document.getElementById('err-purpose');

        let isValid = true;

        const checkInput = (el, errEl, condition) => {
            if (condition) {
                el.classList.add('error');
                errEl.classList.add('show');
                isValid = false;
            } else {
                el.classList.remove('error');
                errEl.classList.remove('show');
            }
        };

        checkInput(nameEl, errName, nameEl.value.trim() === '');
        checkInput(originEl, errOrigin, originEl.value.trim() === '');
        checkInput(orgEl, errOrg, orgEl.value.trim() === '');
        checkInput(purposeEl, errPurpose, purposeEl.value === '');

        if (!isValid) return;

        const name = nameEl.value;
        const origin_city = originEl.value;
        const organization = orgEl.value;
        const visit_purpose_id = purposeEl.value;

        // Ambil data jumlah anggota regu / rombongan
        const partySizeEl = document.getElementById('reg-party-size');
        const party_size = parseInt(partySizeEl ? partySizeEl.value : 1) || 1;

        const group_members = [];
        if (party_size > 1) {
            const memberInputs = document.querySelectorAll('.input-nama-anggota');
            let hasEmpty = false;
            memberInputs.forEach((inp) => {
                const val = inp.value.trim();
                if (!val) {
                    inp.classList.add('border-rose-500');
                    hasEmpty = true;
                } else {
                    inp.classList.remove('border-rose-500');
                    group_members.push(val);
                }
            });

            if (hasEmpty || group_members.length !== (party_size - 1)) {
                alert(`Mohon lengkapi seluruh nama ${party_size - 1} anggota rombongan Anda sebelum melanjutkan.`);
                return;
            }
        }

        localStorage.setItem('mangrove_party_size', party_size);
        localStorage.setItem('mangrove_group_members', JSON.stringify(group_members));
        localStorage.setItem('mangrove_user_name', name);
        localStorage.setItem('mangrove_visit_purpose_id', visit_purpose_id);

        try {
            const regRes = await request('/auth/register', {
                method: 'POST',
                body: JSON.stringify({ 
                    name, 
                    origin_city, 
                    organization, 
                    visit_purpose_id,
                    party_size,
                    group_members
                })
            });
            setToken(regRes.data.token);
            
            await request('/me/consents', {
                method: 'POST',
                body: JSON.stringify({ type: 'location', version: '1.0', granted: true })
            });

            alert('Registrasi Berhasil! Silakan Scan QR untuk masuk.');
            
            window.showScreen('screen-scan');

        } catch (err) {
            alert('Gagal Registrasi: ' + err.message);
        }
    }

    // ==========================================
    // 2. CHECK-IN
    // ==========================================
    async checkIn(qrToken = "GT-01", partySize = null) {
        try {
            const finalPartySize = partySize || parseInt(localStorage.getItem('mangrove_party_size')) || 1;
            const groupMembers = JSON.parse(localStorage.getItem('mangrove_group_members') || '[]');

            const payload = { 
                qr_token: qrToken, 
                party_size: finalPartySize,
                group_members: groupMembers
            };
            const response = await request('/visits/check-in', {
                method: 'POST',
                body: JSON.stringify(payload),
            });
            
            localStorage.setItem('active_visit_uuid', response.data.uuid);
            localStorage.setItem('mangrove_daily_pass_date', new Date().toISOString().slice(0, 10));

            if (window.mulaiPemantauanPeringatanAdmin) {
                window.mulaiPemantauanPeringatanAdmin();
            }
            
            alert('Check-in Berhasil! Silakan pilih rute.');
            
            window.showScreen('screen-routes');
            
            return response.data;
        } catch (err) {
            alert('Gagal Check-in: ' + err.message);
            throw err;
        }
    }

    // ==========================================
    // HELPER TIKET HARIAN (DAILY PASS)
    // ==========================================
    hasActiveDailyPass() {
        const token = getToken();
        const passDate = localStorage.getItem('mangrove_daily_pass_date');
        const today = new Date().toISOString().slice(0, 10);
        return Boolean(token && passDate === today);
    }

    /**
     * Memeriksa apakah data tiket/sesi yang tersimpan di HP pengunjung berasal dari hari yang lalu.
     * Jika hari telah berganti (passDate !== today), otomatis bersihkan sesi agar pengunjung
     * memulai hari baru dengan bersih (wajib registrasi/scan gerbang untuk hari ini).
     */
    checkAndResetExpiredDay() {
        const passDate = localStorage.getItem('mangrove_daily_pass_date');
        if (!passDate) return false;

        const today = new Date().toISOString().slice(0, 10);
        if (passDate !== today) {
            console.info(`[Auto-Reset] Tiket tanggal ${passDate} telah kadaluarsa (Hari ini: ${today}). Membersihkan sesi lama.`);
            this.clearDailyPass();
            return true;
        }
        return false;
    }

    getDailyPassInfo() {
        return {
            userName: localStorage.getItem('mangrove_user_name') || 'Pengunjung',
            partySize: parseInt(localStorage.getItem('mangrove_party_size')) || 1,
            groupMembers: JSON.parse(localStorage.getItem('mangrove_group_members') || '[]'),
            date: localStorage.getItem('mangrove_daily_pass_date') || new Date().toISOString().slice(0, 10)
        };
    }

    clearDailyPass() {
        localStorage.removeItem('active_visit_uuid');
        localStorage.removeItem('mangrove_token');
        localStorage.removeItem('mangrove_daily_pass_date');
        localStorage.removeItem('mangrove_user_name');
        localStorage.removeItem('mangrove_party_size');
        localStorage.removeItem('mangrove_group_members');
        localStorage.removeItem('mangrove_visit_purpose_id');
        localStorage.removeItem('active_sos_id');
        authToken = null;

        if (window.hentikanPemantauanPeringatanAdmin) {
            window.hentikanPemantauanPeringatanAdmin();
        }
        if (window.stopSosTracker) {
            window.stopSosTracker();
        }
    }

    // ==========================================
    // 3. MULAI RUTE (MENDUKUNG JALUR LANJUTAN & TUJUAN PER SESI)
    // ==========================================
    async startRoute(routeCode, visitPurposeId = null) {
        let visitUuid = localStorage.getItem('active_visit_uuid');
        const resolvedPurposeId = visitPurposeId || localStorage.getItem('mangrove_visit_purpose_id') || null;
        const bodyPayload = {
            route_code: routeCode,
            ...(resolvedPurposeId ? { visit_purpose_id: parseInt(resolvedPurposeId, 10) } : {})
        };

        // Jika ada sesi yang berstatus checked_in, jalankan start standar
        if (visitUuid) {
            try {
                const response = await request(`/visits/${visitUuid}/start`, {
                    method: 'POST',
                    body: JSON.stringify(bodyPayload)
                });
                return response.data;
            } catch (err) {
                // Jika error dan pengunjung punya Tiket Harian aktif, alihkan ke /visits/next-route
                if (!this.hasActiveDailyPass()) {
                    throw err;
                }
            }
        }

        // Jika pengunjung memiliki Tiket Harian aktif (misal setelah menyelesaikan jalur 1 jam 08:00,
        // lalu ingin lanjut tracking jalur 2 jam 12:00 dengan tujuan baru tanpa registrasi ulang)
        if (this.hasActiveDailyPass()) {
            const response = await request('/visits/next-route', {
                method: 'POST',
                body: JSON.stringify(bodyPayload)
            });

            if (response?.data?.uuid) {
                localStorage.setItem('active_visit_uuid', response.data.uuid);
            }

            return response.data;
        }

        throw new Error('Sesi kunjungan tidak ditemukan. Silakan scan tiket atau registrasi terlebih dahulu.');
    }

    // ==========================================
    // 4. TRIGGER SOS & STATUS
    // ==========================================
    async triggerSos() {
        const clientUuid = crypto.randomUUID();
        const visitUid = localStorage.getItem('active_visit_uuid');
        
        if (!visitUid) {
            alert('Anda belum check-in! Silakan check-in terlebih dahulu.');
            return null;
        }

        const lat = window.currentUserLocation?.lat || 1.4889;
        const lng = window.currentUserLocation?.lng || 102.0832;

        const payload = {
            client_uuid: clientUuid,
            visit_uid: visitUid,
            location: { lat: Number(lat), lng: Number(lng), accuracy_m: 10 },
            category: 'other',
            message: 'Permintaan bantuan darurat dari pengunjung.'
        };
        
        try {
            const res = await request('/sos', { method: 'POST', body: JSON.stringify(payload) });
            const data = res?.data || res;
            if (data?.id) {
                localStorage.setItem('active_sos_id', data.id);
            }
            return data || true;
        } catch (e) {
            console.error('Gagal kirim SOS:', e);
            return null;
        }
    }

    async checkSosActive() {
        const visitUid = localStorage.getItem('active_visit_uuid');
        try {
            const url = visitUid ? `/sos/active?visit_uid=${encodeURIComponent(visitUid)}` : '/sos/active';
            const res = await request(url);
            return res?.data || null;
        } catch (e) {
            return null;
        }
    }

    async checkCurrentVisit() {
        const visitUid = localStorage.getItem('active_visit_uuid');
        if (!visitUid) return null;
        try {
            const res = await request(`/visits/current?visit_uid=${encodeURIComponent(visitUid)}`);
            return res?.data || null;
        } catch (e) {
            return null;
        }
    }

    // ==========================================
    // 5. CHECK-OUT (MENDUKUNG SELESAI JALUR ATAU AKHIRI KUNJUNGAN)
    // ==========================================
    async checkOut(finishEntireDay = false) {
        // Hentikan pemantauan admin dan hapus sesi aktif SEGERA agar tidak terjadi balapan status (race condition)
        if (window.hentikanPemantauanPeringatanAdmin) {
            window.hentikanPemantauanPeringatanAdmin();
        }
        if (window.stopSosTracker) {
            window.stopSosTracker();
        }

        const visitUid = localStorage.getItem('active_visit_uuid');
        localStorage.removeItem('active_visit_uuid');
        
        if (visitUid) {
            try {
                await request(`/visits/${visitUid}/checkout`, { method: 'POST' });
            } catch (e) {
                console.warn('Checkout notice:', e.message);
            }
        }

        if (finishEntireDay) {
            this.clearDailyPass();
            alert('Kunjungan Anda hari ini telah selesai. Terima kasih telah menjelajahi Ekowisata Mangrove!');
            window.location.reload();
            return;
        }

        // Tiket Harian tetap aktif sehingga pengunjung bisa lanjut rute lain nanti
        alert('🏁 Sesi rute ini telah selesai dicatat!\n\n🎟️ Tiket Kunjungan Harian Anda hari ini tetap AKTIF. Anda dapat beristirahat dan dapat memilih jalur berikutnya kapan saja tanpa registrasi ulang.');
        
        if (window.updateDashboardUi) {
            window.updateDashboardUi();
        }
        if (window.showScreen) {
            window.showScreen('screen-dashboard');
        }
    }

    // ==========================================
    // 6. CHATBOT AI (FUNGSI BARU)
    // ==========================================
    async chatWithAI(message) {
        try {
            const response = await request('/chat', {
                method: 'POST',
                body: JSON.stringify({ message: message })
            });
            return response; // Akan mengembalikan { reply: "..." }
        } catch (error) {
            console.error("Chat API Error:", error);
            throw error;
        }
    }

    resetSession() {
        this.clearDailyPass();
        window.location.reload();
    }
}