<?php

namespace App\Modules\Alert\Services;

use App\Models\VisitSession;
use App\Models\Alert;
use Carbon\Carbon;

class AlertRuleService
{
    /**
     * Dijalankan setiap menit oleh Scheduler.
     */
    public function evaluate(): int
    {
        $createdCount = 0;
        $activeSessions = VisitSession::whereIn('status', ['checked_in', 'in_progress'])
            ->with('route', 'user')
            ->get();

        foreach ($activeSessions as $session) {
            // 1. Aturan IDLE (tidak bergerak > 10 menit)
            if ($this->checkIdle($session)) {
                $createdCount++;
            }

            // 2. Aturan OVERDUE (melewati batas waktu rute)
            if ($this->checkOverdue($session)) {
                $createdCount++;
            }
        }

        return $createdCount;
    }

    protected function checkIdle(VisitSession $session): bool
    {
        if (!$session->last_seen_at) return false;
        
        $idleMinutes = config('mangrove.alert_idle_minutes', 10);
        $isIdle = $session->last_seen_at->diffInMinutes(now()) >= $idleMinutes;

        if ($isIdle && !$this->hasRecentAlert($session, 'idle')) {
            $this->createAlert($session, 'idle', 'medium', 'Pengunjung tidak bergerak', 
                "Sesi {$session->uuid} tidak ada pergerakan selama {$idleMinutes} menit.");
            return true;
        }
        return false;
    }

    protected function checkOverdue(VisitSession $session): bool
    {
        if (!$session->route || !$session->started_at) return false;
        
        $maxDuration = $session->route->max_duration_min;
        $isOverdue = $session->started_at->diffInMinutes(now()) > $maxDuration;

        if ($isOverdue && !$this->hasRecentAlert($session, 'overdue')) {
            $this->createAlert($session, 'overdue', 'high', 'Waktu rute habis',
                "Pengunjung melebihi batas waktu {$maxDuration} menit di rute {$session->route->name}.");
            return true;
        }
        return false;
    }

    /**
     * Cegah alert duplikat dalam 30 menit terakhir.
     */
    protected function hasRecentAlert(VisitSession $session, string $type): bool
    {
        return Alert::where('visit_session_id', $session->id)
            ->where('type', $type)
            ->whereIn('status', ['open', 'acknowledged'])
            ->where('created_at', '>=', now()->subMinutes(30))
            ->exists();
    }

    protected function createAlert(VisitSession $session, string $type, string $severity, string $title, string $message): void
    {
        Alert::create([
            'visit_session_id' => $session->id,
            'type' => $type,
            'severity' => $severity,
            'status' => 'open',
            'title' => $title,
            'message' => $message,
            'context' => ['last_position' => $session->last_position?->toArray()],
        ]);
    }
}