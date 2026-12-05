<?php

namespace App\Modules\Visit\Controllers;

use App\Modules\Visit\Requests\CheckInRequest;
use App\Modules\Visit\Resources\VisitResource;
use App\Modules\Visit\Services\VisitServiceCheckIn;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Exception;

class CheckInController extends Controller
{
    use ApiResponse;

    public function __invoke(CheckInRequest $request, VisitServiceCheckIn $service)
    {
        try {
            $session = $service->checkIn($request->validated(), auth()->id());
            
            return $this->success(new VisitResource($session), [], 201);
        } catch (Exception $e) {
            // Tangkap error 409 (Conflict)
            if ($e->getCode() === 409) {
                return $this->error('CONFLICT', $e->getMessage(), [], 409);
            }
            throw $e;
        }
    }
}