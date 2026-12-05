<?php

namespace App\Modules\Ai\Controllers;

use App\Modules\Ai\Requests\ScanRequest;
use App\Modules\Ai\Resources\SpeciesResource;
use App\Modules\Ai\Services\SpeciesIdentifyService;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;

class ScanController extends Controller
{
    use ApiResponse;

    public function __invoke(ScanRequest $request, SpeciesIdentifyService $service)
    {
        $result = $service->identify($request->file('image'));
        return $this->success(new SpeciesResource($result));
    }
}