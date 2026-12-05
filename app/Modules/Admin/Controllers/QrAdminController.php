<?php

namespace App\Modules\Admin\Controllers;

use App\Models\Gate;
use App\Models\QrCode;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QrAdminController extends Controller
{
    use ApiResponse;

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'gate_id' => 'required|exists:gates,id',
            'expires_in_hours' => 'required|integer|min:1|max:720',
        ]);

        $gate = Gate::findOrFail($validated['gate_id']);
        $nonce = (string) Str::uuid();
        
        // Token = HMAC-SHA256 dari gate_code + nonce
        $tokenContent = "{$gate->code}:{$nonce}";
        $signature = hash_hmac('sha256', $tokenContent, config('app.key'));
        
        $qr = QrCode::create([
            'gate_id' => $gate->id,
            'token_hash' => $signature,
            'nonce' => $nonce,
            'expires_at' => now()->addHours($validated['expires_in_hours']),
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);

        // Token mentah dikembalikan sekali saja untuk dicetak
        return $this->success([
            'qr_id' => $qr->id,
            'gate_code' => $gate->code,
            'qr_token' => "{$gate->code}:{$nonce}", // String ini yang di-QR-kan
            'expires_at' => $qr->expires_at->toIso8601String(),
        ], [], 201);
    }

    public function index()
    {
        $qrs = QrCode::with('gate:id,code,name')->orderBy('created_at', 'desc')->paginate(20);
        return $this->success($qrs);
    }
}