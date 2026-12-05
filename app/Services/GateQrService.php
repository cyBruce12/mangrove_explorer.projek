<?php

namespace App\Services;

use App\Models\Gate;
use App\Models\QrCode;
use App\Models\VisitSession;
use Illuminate\Support\Str;
use Exception;

class GateQrService
{
    /**
     * Dapatkan QR aktif untuk gerbang (default Gerbang Utama / GT-01).
     * Jika tidak ada yang aktif atau sudah expired/used, buat yang baru.
     */
    public function getActiveQr(?int $gateId = null): QrCode
    {
        $gate = $this->resolveGate($gateId);

        // Cari QR yang masih aktif dan belum expired
        $qr = QrCode::where('gate_id', $gate->id)
            ->where('is_active', true)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (!$qr) {
            $qr = $this->generateNewQr($gate->id);
        }

        return $qr;
    }

    /**
     * Buat token QR baru yang unik untuk gerbang.
     * Nonaktifkan QR lama jika masih ada yang aktif.
     */
    public function generateNewQr(?int $gateId = null, ?int $createdBy = null): QrCode
    {
        $gate = $this->resolveGate($gateId);

        // Nonaktifkan QR lama yang belum terpakai untuk gerbang ini
        QrCode::where('gate_id', $gate->id)
            ->where('is_active', true)
            ->whereNull('used_at')
            ->update([
                'is_active' => false,
            ]);

        // Format token unik satu kali pakai (One-Time Token)
        // Contoh: MG-GT01-X7K9M2P4Q8
        $randomPart = strtoupper(Str::random(10));
        $plainToken = "MG-{$gate->code}-{$randomPart}";
        $tokenHash = hash('sha256', $plainToken);

        return QrCode::create([
            'gate_id'     => $gate->id,
            'plain_token' => $plainToken,
            'token_hash'  => $tokenHash,
            'nonce'       => (string) Str::uuid(),
            'expires_at'  => now()->addMinutes(30), // Valid 30 menit jika belum di-scan
            'is_active'   => true,
            'created_by'  => $createdBy ?? auth()->id(),
        ]);
    }

    /**
     * Periksa status sebuah token (apakah sudah di-scan).
     */
    public function checkStatus(string $token): array
    {
        $hash = hash('sha256', $token);

        $qr = QrCode::where('token_hash', $hash)
            ->orWhere('plain_token', $token)
            ->with(['usedByUser', 'gate'])
            ->first();

        if (!$qr) {
            return [
                'status'  => 'not_found',
                'is_used' => true,
            ];
        }

        if (!$qr->is_active || $qr->used_at !== null) {
            // Token sudah digunakan! Ambil QR aktif terbaru untuk admin
            $newQr = $this->getActiveQr($qr->gate_id);

            // Hitung statistik terbaru untuk dashboard
            $todayVisits = VisitSession::whereDate('created_at', today())->count();
            $activeSessions = VisitSession::whereIn('status', ['checked_in', 'in_progress'])->count();

            return [
                'status'     => 'used',
                'is_used'    => true,
                'used_at'    => $qr->used_at?->diffForHumans() ?? 'Baru saja',
                'used_by'    => $qr->usedByUser?->name ?? 'Pengunjung Terdaftar',
                'token'      => $qr->plain_token,
                'stats'      => [
                    'today_visits'    => $todayVisits,
                    'active_sessions' => $activeSessions,
                ],
                'new_qr'     => [
                    'id'                 => $newQr->id,
                    'token'              => $newQr->plain_token,
                    'gate_code'          => $newQr->gate?->code ?? 'GT-01',
                    'gate_name'          => $newQr->gate?->name ?? 'Gerbang Utama',
                    'expires_at'         => $newQr->expires_at->toIso8601String(),
                    'expires_in_seconds' => max(0, now()->diffInSeconds($newQr->expires_at, false)),
                ],
            ];
        }

        // Masih aktif dan menunggu scan
        return [
            'status'             => 'active',
            'is_used'            => false,
            'token'              => $qr->plain_token,
            'expires_in_seconds' => max(0, now()->diffInSeconds($qr->expires_at, false)),
        ];
    }

    /**
     * Konsumsi (gunakan) token QR saat check-in.
     */
    public function consumeQr(string $token, int $userId): QrCode
    {
        $token = trim($token);
        $hash = hash('sha256', $token);

        $qr = QrCode::where('token_hash', $hash)
            ->orWhere('plain_token', $token)
            ->with('gate')
            ->first();

        // Fallback jika input berupa kode gerbang atau prefix (misal 'GT-01' atau 'MG-GT-01')
        if (!$qr) {
            $gateCode = str_ireplace('MG-', '', $token);
            $gate = Gate::where('code', $gateCode)->first() ?? Gate::where('code', $token)->first();
            if ($gate) {
                $qr = QrCode::where('gate_id', $gate->id)
                    ->where('is_active', true)
                    ->whereNull('used_at')
                    ->where('expires_at', '>', now())
                    ->latest('id')
                    ->first();
            }
        }

        if (!$qr) {
            throw new Exception('QR Code tidak terdaftar dalam sistem gerbang.');
        }

        if (!$qr->is_active || $qr->used_at !== null) {
            throw new Exception('QR Code ini sudah pernah digunakan atau telah hangus. 1 QR Code hanya berlaku untuk 1 HP / Pengunjung.');
        }

        if ($qr->expires_at < now()) {
            $qr->update(['is_active' => false]);
            throw new Exception('QR Code telah kedaluwarsa. Minta QR baru kepada admin.');
        }

        // Tandai langsung tidak aktif (expired / consumed)
        $qr->update([
            'is_active'        => false,
            'used_at'          => now(),
            'used_by_user_id'  => $userId,
        ]);

        return $qr;
    }

    private function resolveGate(?int $gateId = null): Gate
    {
        if ($gateId) {
            $gate = Gate::find($gateId);
            if ($gate) return $gate;
        }

        // Default: Gerbang Utama (GT-01)
        return Gate::where('code', 'GT-01')->first() 
            ?? Gate::first() 
            ?? Gate::create([
                'code' => 'GT-01',
                'name' => 'Gerbang Utama',
                'is_active' => true,
            ]);
    }
}
