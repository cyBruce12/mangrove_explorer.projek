<?php

namespace App\Modules\RoutePoi\Controllers;

use App\Models\Route;
use App\Modules\RoutePoi\Resources\RouteResource;
use App\Modules\RoutePoi\Services\RouteService;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;

class PublicRouteController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected RouteService $service
    ) {}

    public function index()
    {
        // Ambil rute yang published
        $routes = Route::where('status', 'published')->get();

        // Format data sesuai kebutuhan index.html
        $data = $routes->map(function ($route) {
            $mainImg = $route->cover_url ?: '/app/img/latar_jalur2.jpeg';
            $gallery = is_array($route->gallery_images) ? $route->gallery_images : [];
            $allImages = array_values(array_unique(array_filter(array_merge([$mainImg], $gallery))));

            return [
                'id' => $route->id,
                'code' => $route->code, // 🛠️ Pastikan ini dikirim
                'title' => $route->name,
                'badge' => $route->code === 'R-MANCING' ? '🎣 Khusus Pemancing' : ucfirst($route->difficulty),
                'distance' => '±' . $route->distance_m . ' meter',
                'estimation' => $route->code === 'R-MANCING' ? 'Fleksibel (4 - 8 Jam)' : ('±' . $route->est_minutes . ' menit'),
                'description' => $route->description,
                'image' => $mainImg,
                'images' => $allImages,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}