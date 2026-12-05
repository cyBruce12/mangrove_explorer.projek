const CACHE_NAME = 'mangrove-offline-v16';
const STATIC_ASSETS = [
    '/app/index.html',
    '/app/',
    '/app/manifest.webmanifest',
    '/app/js/api.js',
    '/app/js/db.js',
    '/app/js/map.js',
    '/app/js/navigasi.js',
    '/app/js/sync.js',
    '/app/js/scanner.js',
    '/app/js/html5-qrcode.min.js',
    '/app/img/logo_mangrove.jpg',
    '/app/img/latar2.jpg',
    '/app/img/latar_jalur2.jpeg',
    '/app/img/latar_jalur3.jpeg',
    '/assets/icons/icon-192.png',
    '/assets/icons/icon-512.png',
];

// 1. Install & Pre-cache Aset
self.addEventListener('install', (event) => {
    self.skipWaiting();
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return Promise.allSettled(
                STATIC_ASSETS.map((url) =>
                    cache.add(url).catch((err) => console.warn(`[SW] Lewati cache ${url}:`, err))
                )
            );
        })
    );
});

// 2. Aktifkan SW baru & hapus cache lama (membersihkan cache ngrok yang korup)
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            );
        }).then(() => self.clients.claim())
    );
});

// 3. Fetch Strategy: Offline-First dengan Validasi Content-Type
self.addEventListener('fetch', (event) => {
    // Hanya tangani GET requests
    if (event.request.method !== 'GET') return;

    const url = event.request.url;

    // A. API requests (hanya cache jika response status 200 dan benar-benar JSON)
    if (url.includes('/api/')) {
        if (url.includes('/api/v1/public/routes') || url.includes('/api/v1/public/pois')) {
            event.respondWith(
                fetch(event.request)
                    .then((networkResponse) => {
                        const contentType = networkResponse ? networkResponse.headers.get('content-type') : '';
                        // Hanya simpan ke cache jika status 200 DAN response adalah JSON murni (menolak HTML warning dari ngrok)
                        if (networkResponse && networkResponse.status === 200 && contentType && contentType.includes('application/json')) {
                            const clone = networkResponse.clone();
                            const cleanUrl = url.split('?')[0];
                            caches.open(CACHE_NAME).then((cache) => {
                                cache.put(cleanUrl, clone);
                            });
                        }
                        return networkResponse;
                    })
                    .catch(() => caches.match(event.request, { ignoreSearch: true }))
            );
        }
        return;
    }

    // B. Navigasi Halaman Utama (HTML Document)
    if (event.request.mode === 'navigate' || url.endsWith('/app') || url.endsWith('/app/')) {
        event.respondWith(
            fetch(event.request)
                .then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        const clone = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(event.request, clone);
                            cache.put('/app/index.html', clone.clone());
                        });
                    }
                    return networkResponse;
                })
                .catch(() => {
                    return caches.match(event.request).then((cached) => {
                        return cached || caches.match('/app/index.html');
                    });
                })
        );
        return;
    }

    // C. Static Assets & External Scripts (Tailwind, MapLibre)
    event.respondWith(
        caches.match(event.request).then((cachedResponse) => {
            if (cachedResponse) return cachedResponse;

            return fetch(event.request)
                .then((networkResponse) => {
                    if (
                        networkResponse &&
                        networkResponse.status === 200 &&
                        (url.includes('/app/') ||
                         url.includes('cdn.tailwindcss.com') ||
                         url.includes('maplibre') ||
                         url.includes('/assets/'))
                    ) {
                        const clone = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(event.request, clone));
                    }
                    return networkResponse;
                })
                .catch((err) => {
                    console.warn('[SW Offline Notice]:', url);
                });
        })
    );
});
