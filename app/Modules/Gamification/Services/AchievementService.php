<?php

namespace App\Modules\Gamification\Services;

use App\Models\Achievement;
use App\Models\VisitSession;
use App\Modules\Gamification\Repositories\AchievementRepository;

class AchievementService
{
    public function __construct(
        protected AchievementRepository $repository
    ) {}

    /**
     * Evaluasi lencana setelah sesi selesai.
     */
    public function evaluate(VisitSession $session): array
    {
        $earned = [];
        $achievements = $this->repository->getAllAchievements();

        foreach ($achievements as $achievement) {
            // Skip jika sudah punya
            if ($this->repository->hasAchievement($session->user_id, $achievement->id)) {
                continue;
            }

            // Cek apakah memenuhi aturan
            if ($this->matchesRule($session, $achievement->rule)) {
                $this->repository->award($session->user_id, $achievement->id, $session->id);
                $earned[] = $achievement;
            }
        }

        return $earned;
    }

    /**
     * Aturan JSON contoh: 
     * {"type": "distance", "value": 1000}  → Jarak > 1000m
     * {"type": "poi_count", "value": 3}    → Mengunjungi 3 POI
     * {"type": "route", "value": "R-SINGKAT"} → Menyelesaikan rute tertentu
     */
    protected function matchesRule(VisitSession $session, array $rule): bool
    {
        switch ($rule['type']) {
            case 'distance':
                return $session->distance_m >= $rule['value'];
            case 'poi_count':
                return $session->poiVisits()->count() >= $rule['value'];
            case 'route':
                return $session->route?->code === $rule['value'];
            default:
                return false;
        }
    }
}