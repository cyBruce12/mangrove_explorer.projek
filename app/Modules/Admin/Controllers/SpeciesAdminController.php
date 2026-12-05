<?php

namespace App\Modules\Admin\Controllers;

use App\Models\Species;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class SpeciesAdminController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Species::orderBy('scientific_name')->paginate(50));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:species,code',
            'scientific_name' => 'required|string|max:150',
            'common_name' => 'nullable|string|max:150',
            'family' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        $species = Species::create(array_merge($validated, ['status' => 'published']));
        return $this->success($species, [], 201);
    }

    public function update(Request $request, int $id)
    {
        $species = Species::findOrFail($id);
        $validated = $request->validate([
            'common_name' => 'sometimes|string|max:150',
            'description' => 'sometimes|string',
        ]);
        $species->update($validated);
        return $this->success($species);
    }
}