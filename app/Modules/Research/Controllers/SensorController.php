<?php

namespace App\Modules\Research\Controllers;

use App\Models\SensorReading;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $readings = SensorReading::with('sensor')
            ->when($request->sensor_id, fn($q, $id) => $q->where('sensor_id', $id))
            ->orderBy('recorded_at', 'desc')
            ->limit(100)
            ->get();
        return $this->success($readings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sensor_id' => ['required', 'exists:sensors,id'],
            'metric' => ['required', 'in:water_level,salinity,temperature,ph'],
            'value' => ['required', 'numeric'],
            'recorded_at' => ['required', 'date'],
        ]);

        $reading = SensorReading::create($validated);
        return $this->success($reading, [], 201);
    }
}