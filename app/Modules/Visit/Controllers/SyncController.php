<?php

namespace App\Modules\Visit\Controllers;

use App\Modules\Visit\Requests\SyncRequest;
use App\Modules\Visit\Services\SyncService;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;

class SyncController extends Controller
{
    use ApiResponse;

    public function __invoke(SyncRequest $request, SyncService $service)
    {
        $result = $service->sync($request->validated(), (int) $request->user()->id);
        return $this->success($result);
    }
}