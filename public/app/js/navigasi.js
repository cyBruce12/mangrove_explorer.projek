// public/app/js/navigasi.js
import { recordLocation } from './map.js';

export class NavigasiTurnByTurn {
    constructor(routeCoordinates, mapInstance) {
        // Salinan array agar data asli tidak rusak
        this.coordinates = [...routeCoordinates];
        this.map = mapInstance;
        this.thresholdDistance = 20; 
        
        this.totalDistanceEl = document.getElementById('total-distance'); 
        this.totalTimeEl = document.getElementById('total-time'); 
        this.currentMarker = null; 
        
        this.isSimulasi = false; 
        this.simulasiIndex = 0;
        
        this.isReturning = false;
        this.hasReachedEnd = false; 
        this.lastRecorded = 0;
    }

    hitungJarak(lat1, lon1, lat2, lon2) {
        const R = 6371e3;
        const φ1 = lat1 * Math.PI / 180;
        const φ2 = lat2 * Math.PI / 180;
        const Δφ = (lat2 - lat1) * Math.PI / 180;
        const Δλ = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) + Math.cos(φ1) * Math.cos(φ2) * Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    hitungBearing(lat1, lon1, lat2, lon2) {
        const φ1 = lat1 * Math.PI / 180;
        const φ2 = lat2 * Math.PI / 180;
        const Δλ = (lon2 - lon1) * Math.PI / 180;
        const y = Math.sin(Δλ) * Math.cos(φ2);
        const x = Math.cos(φ1) * Math.sin(φ2) - Math.sin(φ1) * Math.cos(φ2) * Math.cos(Δλ);
        const θ = Math.atan2(y, x);
        return (θ * 180 / Math.PI + 360) % 360;
    }

    mulaiNavigasi() {
        if (!navigator.geolocation) {
            alert("Browser Anda tidak mendukung GPS.");
            return;
        }

        this.buatMarkerPengguna();

        if (this.map) {
            this.map.jumpTo({
                center: [this.coordinates[0][0], this.coordinates[0][1]],
                zoom: 17
            });
        }

        const isLaptop = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';

        if (isLaptop) {
            console.log("Mode Laptop: Menjalankan Simulasi.");
            this.isSimulasi = true;
            this.simulasiIndex = 0; 
            setTimeout(() => this.simulasiUpdate(), 2500); 
        } else {
            this.isSimulasi = false;
            this.watchId = navigator.geolocation.watchPosition(
                (position) => {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    this.updateNavigasi(userLat, userLng);

                    const badge = document.getElementById('nav-gps-badge');
                    if (badge) {
                        badge.className = "inline-flex items-center gap-1.5 text-[11px] text-emerald-700 font-semibold bg-emerald-50 px-3 py-1 rounded-full";
                        badge.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> GPS Terhubung';
                    }
                },
                (error) => {
                    console.warn("GPS Notice (code " + error.code + "):", error.message);
                    const badge = document.getElementById('nav-gps-badge');
                    if (error.code === 1) { // PERMISSION_DENIED
                        if (badge) {
                            badge.className = "inline-flex items-center gap-1.5 text-[11px] text-rose-700 font-semibold bg-rose-50 px-3 py-1 rounded-full";
                            badge.innerHTML = '<span class="w-2 h-2 rounded-full bg-rose-500"></span> Izin Lokasi Ditolak';
                        }
                    } else if (error.code === 3) { // TIMEOUT
                        if (badge && !window.currentUserLocation) {
                            badge.className = "inline-flex items-center gap-1.5 text-[11px] text-amber-700 font-semibold bg-amber-50 px-3 py-1 rounded-full";
                            badge.innerHTML = '<span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span> Mencari Sinyal GPS...';
                        }
                    }
                },
                { enableHighAccuracy: true, maximumAge: 5000, timeout: 15000 }
            );
        }
    }

    buatMarkerPengguna() {
        if (this.map) {
            const el = document.createElement('div');
            el.innerHTML = `
                <div style="width: 28px; height: 28px; background: #3b82f6; border: 3px solid white; border-radius: 50%; box-shadow: 0 0 10px rgba(59,130,246,0.8); display: flex; justify-content: center; align-items: center;">
                    <div style="width: 0; height: 0; border-left: 7px solid transparent; border-right: 7px solid transparent; border-bottom: 14px solid white; transform: rotate(0deg); transition: transform 0.3s;"></div>
                </div>
            `;

            this.currentMarker = new maplibregl.Marker({ element: el, rotationAlignment: 'map' })
                .setLngLat([this.coordinates[0][0], this.coordinates[0][1]])
                .addTo(this.map);
        }
    }

    updateNavigasi(userLat, userLng) {
        window.currentUserLocation = { lat: userLat, lng: userLng };

        if (!this.lastRecorded || Date.now() - this.lastRecorded > 2500) {
            this.lastRecorded = Date.now();
            recordLocation(userLat, userLng);
        }

        if (this.currentMarker) {
            this.currentMarker.setLngLat([userLng, userLat]);
            this.map.easeTo({ center: [userLng, userLat], zoom: 17, duration: 1000 }); 
        }

        let nearestIndex = 0;
        let minDistance = Infinity;

        for (let i = 0; i < this.coordinates.length; i++) {
            const dist = this.hitungJarak(userLat, userLng, this.coordinates[i][1], this.coordinates[i][0]);
            if (dist < minDistance) {
                minDistance = dist;
                nearestIndex = i;
            }
        }

        const endPoint = this.coordinates[this.coordinates.length - 1];
        const jarakKeUjung = this.hitungJarak(userLat, userLng, endPoint[1], endPoint[0]);

        // 🛠️ PERBAIKAN: Deteksi ujung HANYA jika jarak ke titik terakhir <= 5 meter
        const sudahDiUjung = jarakKeUjung <= 5;

        // 1. Sampai di finish (pertama kali)
        if (sudahDiUjung && !this.hasReachedEnd) {
            this.hasReachedEnd = true;
            this.isReturning = true;
            
            window.updateNavInstruction({ 
                distance: "0 meter", 
                instruction: "Anda telah sampai di titik akhir rute jelajah", 
                direction: "finish" 
            });
            window.toggleNavInstruction(true);

            // Hentikan simulasi total sebelum transisi
            this.isSimulasi = false; 

            setTimeout(() => {
                // Balik arah rute (gunakan salinan baru agar aman)
                this.coordinates = [...this.coordinates].reverse(); 
                
                // Paksa marker pindah ke titik awal baru (Gazebo)
                if (this.currentMarker) {
                    this.currentMarker.setLngLat([this.coordinates[0][0], this.coordinates[0][1]]);
                }

                this.simulasiIndex = 0;     
                this.isSimulasi = true; 
                this.simulasiUpdate(); 
            }, 3000);
            
            return;
        }

        // 2. Kembali ke Gazebo (rute pulang)
        if (sudahDiUjung && this.hasReachedEnd && this.isSimulasi) {
            window.updateNavInstruction({ 
                distance: "0 meter", 
                instruction: "Selamat! Anda telah menyelesaikan rute jelajah dan kembali ke garis awal", 
                direction: "finish" 
            });
            if (this.totalDistanceEl) this.totalDistanceEl.textContent = "0.0 km";
            if (this.totalTimeEl) this.totalTimeEl.textContent = "0 mnt";
            
            this.isSimulasi = false; 
            window.toggleNavInstruction(true);
            return;
        }

        // LOGIKA NAVIGASI NORMAL
        this.updateTotalSisa(nearestIndex);
        let nextTurnIndex = this.cariBelokanBerikutnya(nearestIndex);

        if (nextTurnIndex !== -1) {
            let jarakKeBelokan = this.hitungJarak(userLat, userLng, this.coordinates[nearestIndex][1], this.coordinates[nearestIndex][0]);
            
            for (let i = nearestIndex; i < nextTurnIndex; i++) {
                const p1 = this.coordinates[i];
                const p2 = this.coordinates[i + 1];
                jarakKeBelokan += this.hitungJarak(p1[1], p1[0], p2[1], p2[0]);
            }

            const turnPoint = this.coordinates[nextTurnIndex];
            const prevPoint = this.coordinates[nextTurnIndex - 1];
            const nextPoint = this.coordinates[nextTurnIndex + 1];
            
            const bearingIn = this.hitungBearing(prevPoint[1], prevPoint[0], turnPoint[1], turnPoint[0]);
            const bearingOut = this.hitungBearing(turnPoint[1], turnPoint[0], nextPoint[1], nextPoint[0]);
            
            let selisihSudut = bearingOut - bearingIn;
            if (selisihSudut > 180) selisihSudut -= 360;
            if (selisihSudut < -180) selisihSudut += 360;

            let arah = "straight";
            let teks = this.isReturning ? "Kembali ke titik awal" : "Lurus mengikuti jalur";

            if (selisihSudut > 30 && selisihSudut < 160) {
                arah = "right"; teks = this.isReturning ? "Kembali, Belok Kanan" : "Belok Kanan";
            } else if (selisihSudut < -30 && selisihSudut > -160) {
                arah = "left"; teks = this.isReturning ? "Kembali, Belok Kiri" : "Belok Kiri";
            }

            if (jarakKeBelokan <= this.thresholdDistance) {
                window.updateNavInstruction({
                    distance: `${Math.round(jarakKeBelokan)} meter`,
                    instruction: teks,
                    direction: arah
                });
            } else {
                window.updateNavInstruction({
                    distance: `${Math.round(jarakKeBelokan)} meter`,
                    instruction: this.isReturning ? "Lurus kembali ke titik awal" : "Lurus mengikuti jalur",
                    direction: "straight"
                });
            }
            window.toggleNavInstruction(true);
        } else {
            window.updateNavInstruction({
                distance: `${Math.round(jarakKeUjung)} meter`,
                instruction: this.isReturning ? "Kembali ke titik awal" : "Lurus sampai tujuan",
                direction: "straight"
            });
            window.toggleNavInstruction(true);
        }
    }

    cariBelokanBerikutnya(indexSekarang) {
        for (let i = indexSekarang + 1; i < this.coordinates.length - 1; i++) {
            const p1 = this.coordinates[i - 1];
            const p2 = this.coordinates[i];
            const p3 = this.coordinates[i + 1];

            const b1 = this.hitungBearing(p1[1], p1[0], p2[1], p2[0]);
            const b2 = this.hitungBearing(p2[1], p2[0], p3[1], p3[0]);
            
            let diff = b2 - b1;
            if (diff > 180) diff -= 360;
            if (diff < -180) diff += 360;

            if (Math.abs(diff) > 40) {
                return i; 
            }
        }
        return -1; 
    }

    updateTotalSisa(nearestIndex) {
        let totalJarak = 0;
        for (let i = nearestIndex; i < this.coordinates.length - 1; i++) {
            const p1 = this.coordinates[i];
            const p2 = this.coordinates[i + 1];
            totalJarak += this.hitungJarak(p1[1], p1[0], p2[1], p2[0]);
        }

        const kecepatanBerjalan = 1.4;
        const estimasiDetik = totalJarak / kecepatanBerjalan;
        const estimasiMenit = Math.ceil(estimasiDetik / 60);

        if (this.totalDistanceEl) this.totalDistanceEl.textContent = `${(totalJarak / 1000).toFixed(1)} km`;
        if (this.totalTimeEl) this.totalTimeEl.textContent = `${estimasiMenit} mnt`;
    }

    simulasiUpdate() {
        if (!this.isSimulasi) return;
        
        // Jika index sudah di ujung, panggil update di titik terakhir dan berhenti
        if (this.simulasiIndex >= this.coordinates.length - 1) {
            const lastPoint = this.coordinates[this.coordinates.length - 1];
            this.updateNavigasi(lastPoint[1], lastPoint[0]);
            return; 
        }
        
        const target = this.coordinates[this.simulasiIndex];
        this.updateNavigasi(target[1], target[0]); 

        this.simulasiIndex++; 
        setTimeout(() => this.simulasiUpdate(), 2000); 
    }
}