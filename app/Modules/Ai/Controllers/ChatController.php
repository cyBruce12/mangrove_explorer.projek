<?php

namespace App\Modules\Ai\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $pesanPengguna = $request->input('message');
        $apiKey = env('GEMINI_API_KEY');

        if (!$apiKey) {
            return response()->json(['reply' => 'API Key tidak ditemukan di .env'], 500);
        }

        try {
            // 🛠️ Mengikuti dokumentasi resmi Interactions API
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-goog-api-key' => $apiKey,
            ])->post('https://generativelanguage.googleapis.com/v1beta/interactions', [
                'model' => 'gemini-3.8-flash',
                'input' => $pesanPengguna,
            ]);

            // Jika Google menolak, tampilkan pesan error asli dari Google
            if ($response->failed()) {
                $errorBody = $response->json();
                $errorMessage = $errorBody['error']['message'] ?? $response->body();
                
                Log::error('Gemini API Error: ' . $errorMessage);
                
                return response()->json([
                    'reply' => 'Google API Error: ' . $errorMessage
                ], 500);
            }

            $data = $response->json();
            
            // Ambil output_text dari respons Interactions API
            $jawaban = $data['output_text'] ?? 'Maaf, saya tidak menerima jawaban.';

            return response()->json(['reply' => $jawaban]);

        } catch (\Exception $e) {
            Log::error('Chat Controller Exception: ' . $e->getMessage());
            return response()->json([
                'reply' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }
}