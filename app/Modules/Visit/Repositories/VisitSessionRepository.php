<?php

namespace App\Modules\Visit\Repositories;

use App\Models\VisitSession;

class VisitSessionRepository
{
    public function getActiveSession(int $userId): ?VisitSession
    {
        // 1. Auto-complete sesi yang menggantung dari hari-hari sebelumnya
        VisitSession::where('user_id', $userId)
            ->whereIn('status', ['checked_in', 'in_progress'])
            ->whereDate('checked_in_at', '<', today())
            ->update([
                'status' => 'completed',
                'ended_at' => now(),
            ]);

        // 2. Ambil hanya sesi aktif yang tercatat hari ini
        return VisitSession::where('user_id', $userId)
            ->whereIn('status', ['checked_in', 'in_progress'])
            ->whereDate('checked_in_at', today())
            ->first();
    }

    public function createSession(array $data): VisitSession
    {
        return VisitSession::create($data);
    }
}