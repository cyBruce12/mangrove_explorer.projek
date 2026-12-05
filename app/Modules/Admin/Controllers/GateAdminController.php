<?php

namespace App\Modules\Admin\Controllers;

use App\Models\Gate;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class GateAdminController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Gate::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:gates,code',
            'name' => 'required|string|max:120',
            'capacity_per_day' => 'nullable|integer|min:0',
        ]);

        $gate = Gate::create(array_merge($validated, ['is_active' => true]));
        return $this->success($gate, [], 201);
    }

    public function update(Request $request, int $id)
    {
        $gate = Gate::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|string|max:120',
            'capacity_per_day' => 'sometimes|integer',
            'is_active' => 'sometimes|boolean',
        ]);
        $gate->update($validated);
        return $this->success($gate);
    }
}