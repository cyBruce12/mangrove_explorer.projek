<?php

namespace App\Modules\Gamification\Repositories;

use App\Models\Achievement;
use App\Models\UserAchievement;
use Illuminate\Database\Eloquent\Collection;

class AchievementRepository
{
    public function getAllAchievements(): Collection
    {
        return Achievement::orderBy('name')->get();
    }

    public function getUserAchievements(int $userId): Collection
    {
        return UserAchievement::with('achievement')
            ->where('user_id', $userId)
            ->orderBy('awarded_at', 'desc')
            ->get();
    }

    public function hasAchievement(int $userId, int $achievementId): bool
    {
        return UserAchievement::where('user_id', $userId)
            ->where('achievement_id', $achievementId)
            ->exists();
    }

    public function award(int $userId, int $achievementId, ?int $visitSessionId = null): UserAchievement
    {
        return UserAchievement::create([
            'user_id' => $userId,
            'achievement_id' => $achievementId,
            'visit_session_id' => $visitSessionId,
            'awarded_at' => now(),
        ]);
    }
}