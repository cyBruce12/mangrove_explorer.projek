<?php

namespace App\Modules\Ai\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ChatController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // 1. Validasi input dari Frontend
        $request->validate([
            'message' => 'required|string|max:500'
        ]);

        $pesan = $request->input('message');

        // 2. Kembalikan respons simulasi
        return response()->json([
            'reply' => "Halo! Pesan Anda berhasil diterima oleh Laravel: '" . $pesan . "'. Koneksi berhasil!"
        ]);
    }
}