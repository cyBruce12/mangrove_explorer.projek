<?php

namespace App\Modules\Visit\Services;

use App\Models\Gate;
use App\Models\VisitSession;
use App\Modules\Visit\Repositories\VisitSessionRepository;
use App\Services\GateQrService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Exception;

class VisitServiceCheckIn
{
    public function __construct(
        protected VisitSessionRepository $sessionRepository,
        protected GateQrService $gateQrService
    ) {}

    public function checkIn(array $data, int $userId): VisitSession
    {
        $qrToken = trim($data['qr_token'] ?? '');

        // 1. Cek apakah user sudah punya sesi aktif
        if ($this->sessionRepository->getActiveSession($userId)) {
            throw new Exception('Anda masih memiliki sesi kunjungan yang aktif.', 409);
        }

        // 2. Validasi & Konsumsi Token QR Dinamis dari Admin (Single-use 1 HP)
        try {
            $qrCode = $this->gateQrService->consumeQr($qrToken, $userId);
            $gate = $qrCode->gate;
        } catch (Exception $e) {
            throw ValidationException::withMessages(['qr_token' => $e->getMessage()]);
        }

        if (!$gate || !$gate->is_active) {
            throw ValidationException::withMessages(['qr_token' => 'Gerbang sedang tidak aktif.']);
        }

        // 3. Cek kapasitas gerbang (jika di-set > 0)
        if ($gate->capacity_per_day > 0) {
            $todayVisits = VisitSession::where('gate_id', $gate->id)
                ->whereDate('checked_in_at', today())->count();
            
            if ($todayVisits >= $gate->capacity_per_day) {
                throw new Exception('Kapasitas harian gerbang ini sudah penuh.', 409);
            }
        }

        // Pastikan kolom visit_purpose_id ada pada visit_sessions
        if (Schema::hasTable('visit_sessions') && !Schema::hasColumn('visit_sessions', 'visit_purpose_id')) {
            Schema::table('visit_sessions', function (Blueprint $table) {
                $table->foreignId('visit_purpose_id')->nullable()->after('route_id')->constrained('visit_purposes')->nullOnDelete();
            });
        }

        // 4. Buat Sesi Baru
        $user = auth()->user();
        $groupMembers = $data['group_members'] ?? ($user?->group_members ?? null);
        $partySize = $data['party_size'] ?? ($groupMembers ? count($groupMembers) + 1 : 1);

        $session = $this->sessionRepository->createSession([
            'uuid' => (string) Str::uuid(),
            'user_id' => $userId,
            'gate_id' => $gate->id,
            'visit_purpose_id' => $data['visit_purpose_id'] ?? $user?->visit_purpose_id,
            'status' => 'checked_in',
            'party_size' => $partySize,
            'group_members' => $groupMembers,
            'checked_in_at' => now(),
            'last_seen_at' => now(),
            'device_info' => $data['device'] ?? null,
        ]);

        // Catat relasi session id pada record QR
        $qrCode->update(['used_by_session_id' => $session->id]);

        return $session;
    }
}
