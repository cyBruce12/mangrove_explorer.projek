<?php

namespace App\Modules\RoutePoi\Repositories;

use App\Models\Route;
use Illuminate\Database\Eloquent\Collection;

class RouteRepository
{
    /**
     * Ambil rute published, dengan filter opsional berdasarkan kategori.
     */
    public function getPublishedRoutes(?string $category = null): Collection
    {
        return Route::where('status', 'published')
            ->when($category, fn($q) => $q->where('category', $category))
            ->orderBy('difficulty')
            ->get();
    }

    /**
     * Rekomendasi rute berdasarkan tujuan kunjungan (visit_purpose_id).
     */
    public function getRecommendedRoutes(int $visitPurposeId): Collection
    {
        $purpose = \App\Models\VisitPurpose::findOrFail($visitPurposeId);
        
        return Route::where('status', 'published')
            ->where('category', $purpose->route_category)
            ->orderBy('difficulty')
            ->get();
    }

    public function getRouteDetail(int $routeId): ?Route
    {
        return Route::with([
            'segments.segment.fromNode', 
            'segments.segment.toNode',
            'pois'
        ])->where('status', 'published')->find($routeId);
    }
}