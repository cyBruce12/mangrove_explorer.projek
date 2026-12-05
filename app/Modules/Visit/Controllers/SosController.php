<?php

namespace App\Modules\Visit\Controllers;

use App\Modules\Visit\Requests\SosRequest;
use App\Modules\Visit\Resources\SosResource;
use App\Modules\Visit\Services\SosService;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use App\Models\SosEvent;
use Illuminate\Http\Request;

class SosController extends Controller
{
    use ApiResponse;

    public function store(SosRequest $request, SosService $service)
    {
        $sos = $service->trigger($request->validated(), (int) $request->user()->id);
        return $this->success(new SosResource($sos), ['message' => 'Permintaan bantuan diterima.'], 202);
    }

    public function active(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return $this->success(null);
        }

        $visitUid = $request->query('visit_uid');

        $query = SosEvent::whereHas('visitSession', function($q) use ($user, $visitUid) {
            $q->where('user_id', $user->id);
            if ($visitUid) {
                $q->where('uuid', $visitUid);
            }
        })
        ->latest('triggered_at');

        $sos = $query->first();

        return $this->success($sos ? new SosResource($sos) : null);
    }

    public function show($id)
    {
        $sos = SosEvent::where('id', $id)->whereHas('visitSession', function($q) {
            $q->where('user_id', auth()->id());
        })->firstOrFail();

        return $this->success(new SosResource($sos));
    }

    public function cancel($id)
    {
        $sos = SosEvent::where('id', $id)->whereHas('visitSession', function($q) {
            $q->where('user_id', auth()->id());
        })->firstOrFail();

        if ($sos->status === 'open') {
            $sos->update(['status' => 'false_alarm', 'resolved_at' => now()]);
        }

        return $this->success(new SosResource($sos));
    }
}