<?php

namespace App\Modules\RoutePoi\Controllers;

use App\Modules\RoutePoi\Resources\PoiResource;
use App\Modules\RoutePoi\Services\PoiService;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;

class PoiController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected PoiService $service
    ) {}

    public function show(string|int $id)
    {
        $poi = $this->service->getPoiDetail($id);
        return $this->success(new PoiResource($poi));
    }
}