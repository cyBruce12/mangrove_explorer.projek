<?php

namespace App\Modules\Alert\Controllers;

use App\Modules\Alert\Repositories\AlertRepository;
use App\Modules\Alert\Requests\UpdateAlertRequest;
use App\Modules\Alert\Resources\AlertResource;
use App\Modules\Alert\Services\AlertService;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;

class AlertController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected AlertRepository $repository,
        protected AlertService $service
    ) {}

    // --- ENDPOINT ALERTS ---
    public function index()
    {
        $alerts = $this->repository->getOpenAlerts();
        return $this->success(AlertResource::collection($alerts));
    }

    public function update(UpdateAlertRequest $request, int $id)
    {
        $alert = $this->repository->findAlert($id);
        $action = $request->validated()['action'];

        $result = match ($action) {
            'acknowledge' => $this->service->acknowledge($alert, auth()->id()),
            'resolve' => $this->service->resolve($alert, auth()->id(), $request->note),
            default => $alert,
        };

        return $this->success(new AlertResource($result));
    }

    // --- ENDPOINT SOS ---
    public function sosIndex()
    {
        $sosList = $this->repository->getOpenSos();
        return $this->success(\App\Modules\Visit\Resources\SosResource::collection($sosList));
    }

    public function sosUpdate(UpdateAlertRequest $request, int $id)
    {
        $sos = $this->repository->findSos($id);
        $action = $request->validated()['action'];

        $result = match ($action) {
            'dispatch' => $this->service->dispatchSos($sos, auth()->id()),
            'resolve' => $this->service->resolveSos($sos, auth()->id(), $request->note),
            default => $sos,
        };

        return $this->success(new \App\Modules\Visit\Resources\SosResource($result));
    }
}