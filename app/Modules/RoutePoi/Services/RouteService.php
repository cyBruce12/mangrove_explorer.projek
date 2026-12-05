<?php

namespace App\Modules\RoutePoi\Services;

use App\Models\Route;
use App\Modules\RoutePoi\Repositories\RouteRepository;

class RouteService
{
    public function __construct(
        protected RouteRepository $repository
    ) {}

    public function getPublicRoutes(?string $category = null)
    {
        return $this->repository->getPublishedRoutes($category);
    }

    public function getRecommendedRoutes(int $visitPurposeId)
    {
        return $this->repository->getRecommendedRoutes($visitPurposeId);
    }

    public function getRouteDetail(int $routeId): Route
    {
        $route = $this->repository->getRouteDetail($routeId);
        if (!$route) {
            abort(404, 'Rute tidak ditemukan atau belum dipublikasikan.');
        }
        return $route;
    }
}