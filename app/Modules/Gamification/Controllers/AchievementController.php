<?php

namespace App\Modules\Gamification\Controllers;

use App\Modules\Gamification\Repositories\AchievementRepository;
use App\Modules\Gamification\Resources\AchievementResource;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\Achievement;

class AchievementController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected AchievementRepository $repository
    ) {}

    /**
     * GET /api/v1/me/achievements
     * Lencana milik pengunjung yang sedang login.
     */
    public function myAchievements(Request $request)
    {
        $achievements = $this->repository->getUserAchievements($request->user()->id);
        return $this->success(AchievementResource::collection($achievements));
    }

    /**
     * GET /api/v1/admin/achievements
     * Daftar semua lencana (Admin).
     */
    public function index()
    {
        $achievements = $this->repository->getAllAchievements();
        return $this->success(AchievementResource::collection($achievements));
    }

    /**
     * POST /api/v1/admin/achievements
     * Membuat lencana baru (Admin).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:achievements,code',
            'name' => 'required',
            'rule' => 'required|array',
        ]);

        $achievement = Achievement::create($validated);
        return $this->success(new AchievementResource($achievement), [], 201);
    }
}