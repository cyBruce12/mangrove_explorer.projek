// chat.js - Chatbot RAG & Fallback FAQ

import { getToken } from './api.js';

const FALLBACK_FAQ = {
    'apa itu mangrove': 'Mangrove adalah ekosistem hutan pantai yang didominasi oleh pohon bakau, berperan penting dalam menahan abrasi dan menjadi habitat berbagai spesies.',
    'jam buka': 'Kawasan Mangrove Explore buka setiap hari dari pukul 08.00 hingga 17.00 WIB.',
    'rute termudah': 'Rute Susur Singkat cocok untuk pemula dengan jarak ±500m dan waktu tempuh ±40 menit.',
    'sos': 'Untuk keadaan darurat, tahan tombol SOS merah di bagian bawah layar selama 2 detik.',
};

export async function askChatbot(question) {
    const questionLower = question.toLowerCase().trim();

    // 1. Cari di FAQ lokal dulu (prioritas offline)
    for (const [key, answer] of Object.entries(FALLBACK_FAQ)) {
        if (questionLower.includes(key)) {
            return { answer, source: 'offline_faq' };
        }
    }

    // 2. Coba kirim ke server (selalu coba, abaikan cek online)
    try {
        const token = getToken();
        if (!token) {
            return { 
                answer: 'Anda belum melakukan check-in. Silakan Scan QR terlebih dahulu.', 
                source: 'error' 
            };
        }

        const response = await fetch('/api/v1/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`,
            },
            body: JSON.stringify({ question }),
        });

        if (response.ok) {
            const data = await response.json();
            return { answer: data.data.answer, source: 'server' };
        } else {
            const errData = await response.json().catch(() => ({}));
            return { 
                answer: `Error ${response.status}: ${errData.message || 'Gagal memanggil AI'}`, 
                source: 'error' 
            };
        }
    } catch (e) {
        return { 
            answer: `Koneksi gagal: ${e.message}. Pastikan internet terhubung.`, 
            source: 'error' 
        };
    }
}

export function showChatUI() {
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position: fixed; bottom: 0; left: 0; right: 0; height: 60vh;
        background: white; border-radius: 16px 16px 0 0; z-index: 1000;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.15); display: flex; flex-direction: column;
    `;
    overlay.innerHTML = `
        <div style="padding: 16px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
            <strong>🤖 Tanya Mangrove AI</strong>
            <button onclick="this.closest('div').parentElement.remove()" 
                    style="background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
        </div>
        <div id="chat-messages" style="flex: 1; overflow-y: auto; padding: 16px; font-size: 14px;"></div>
        <div style="padding: 16px; border-top: 1px solid #eee; display: flex; gap: 8px;">
            <input id="chat-input" type="text" placeholder="Tanya sesuatu..." 
                   style="flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
            <button id="chat-send" style="background: #2E7D32; color: white; border: none; padding: 10px 16px; border-radius: 8px;">Kirim</button>
        </div>
    `;
    document.body.appendChild(overlay);

    const input = document.getElementById('chat-input');
    const sendBtn = document.getElementById('chat-send');
    const messages = document.getElementById('chat-messages');

    async function sendMessage() {
        const text = input.value.trim();
        if (!text) return;
        
        messages.innerHTML += `<div style="text-align: right; margin-bottom: 8px;"><span style="background: #2E7D32; color: white; padding: 8px 12px; border-radius: 12px; display: inline-block;">${text}</span></div>`;
        input.value = '';

        const response = await askChatbot(text);
        messages.innerHTML += `<div style="margin-bottom: 8px;"><span style="background: #f0f0f0; padding: 8px 12px; border-radius: 12px; display: inline-block;">${response.answer}</span></div>`;
        messages.scrollTop = messages.scrollHeight;
    }

    sendBtn.onclick = sendMessage;
    input.onkeypress = (e) => { if (e.key === 'Enter') sendMessage(); };
}