<?php

namespace App\Modules\Auth\Controllers;

use App\Modules\Auth\Requests\RegisterVisitorRequest;
use App\Modules\Auth\Resources\VisitorResource;
use App\Modules\Auth\Services\AuthVisitorService;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;

class RegisterVisitorController extends Controller
{
    use ApiResponse;

    public function __invoke(RegisterVisitorRequest $request, AuthVisitorService $service)
    {
        $result = $service->register($request->validated());

        return $this->success([
            'user' => new VisitorResource($result['user']),
            'token' => $result['token'],
        ], [], 201);
    }
}