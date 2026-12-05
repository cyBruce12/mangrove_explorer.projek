<?php

namespace App\Modules\Admin\Controllers;

use App\Models\KnowledgeChunk;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class KnowledgeAdminController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(KnowledgeChunk::with('species:id,common_name')->paginate(20));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'species_id' => 'nullable|exists:species,id',
        ]);

        $chunk = KnowledgeChunk::create(array_merge($validated, ['is_published' => true]));
        return $this->success($chunk, [], 201);
    }

    public function update(Request $request, int $id)
    {
        $chunk = KnowledgeChunk::findOrFail($id);
        $chunk->update($request->validated());
        return $this->success($chunk);
    }

    public function destroy(int $id)
    {
        KnowledgeChunk::findOrFail($id)->delete();
        return $this->success(['message' => 'Chunk dihapus.']);
    }
}