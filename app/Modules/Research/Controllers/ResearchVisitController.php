<?php

namespace App\Modules\Research\Controllers;

use App\Modules\Research\Requests\ResearchFilterRequest;
use App\Modules\Research\Resources\ResearchVisitResource;
use App\Modules\Research\Services\ResearchService;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;

class ResearchVisitController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ResearchService $service
    ) {}

    public function index(ResearchFilterRequest $request)
    {
        $summary = $this->service->getSummary($request->validated());
        return $this->success(new ResearchVisitResource($summary));
    }

    public function spatial(string $visitUuid)
    {
        $geojson = $this->service->getSpatial($visitUuid);
        return $this->success($geojson);
    }
}