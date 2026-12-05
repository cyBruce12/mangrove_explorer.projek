// db.js - Menggunakan IndexedDB native
const DB_NAME = 'MangroveOfflineDB';
const DB_VERSION = 2; // Dinaikkan ke 2 karena kita menambahkan index baru
let db;

export function initDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(DB_NAME, DB_VERSION);

        request.onerror = (event) => reject('Gagal membuka DB: ' + event.target.error);

        request.onupgradeneeded = (event) => {
            const database = event.target.result;
            
            // Hapus store lama jika ada, lalu buat yang baru (karena perubahan skema)
            if (database.objectStoreNames.contains('sync_queue')) {
                database.deleteObjectStore('sync_queue');
            }
            
            // Buat ulang dengan keyPath client_uid
            database.createObjectStore('sync_queue', { keyPath: 'client_uid' });
            
            if (!database.objectStoreNames.contains('packages')) {
                database.createObjectStore('packages', { keyPath: 'key' });
            }
        };

        request.onsuccess = (event) => {
            db = event.target.result;
            console.log('✅ IndexedDB siap');
            resolve(db);
        };
    });
}

export function getDB() {
    return db;
}

// --- FUNGSI UNTUK ANTREAN ---

// TAMBAHKAN FUNGSI INI agar sesuai dengan panggilan di map.js: addToQueue('location', data)
export async function addToQueue(type, data) {
    return new Promise((resolve, reject) => {
        // Pastikan data memiliki client_uid sebagai primary key
        const item = {
            client_uid: data.client_uuid,
            type: type,
            data: data
        };

        const tx = db.transaction('sync_queue', 'readwrite');
        const store = tx.objectStore('sync_queue');
        const req = store.put(item);
        req.onsuccess = () => {
            console.log("➕ Data masuk antrean:", type, data.client_uuid);
            resolve();
        };
        req.onerror = (e) => reject(e);
    });
}

export async function getQueue() {
    return new Promise((resolve, reject) => {
        const tx = db.transaction('sync_queue', 'readonly');
        const store = tx.objectStore('sync_queue');
        const req = store.getAll();
        req.onsuccess = () => resolve(req.result);
        req.onerror = (e) => reject(e);
    });
}

export async function clearQueue(uids) {
    return new Promise((resolve, reject) => {
        const tx = db.transaction('sync_queue', 'readwrite');
        const store = tx.objectStore('sync_queue');
        uids.forEach(uid => {
            if(uid) store.delete(uid);
        });
        tx.oncomplete = () => resolve();
        tx.onerror = (e) => reject(e);
    });
}