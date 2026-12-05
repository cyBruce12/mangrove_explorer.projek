<?php

namespace App\Modules\Ai\Repositories;

use App\Models\KnowledgeChunk;
use Illuminate\Database\Eloquent\Collection;

class KnowledgeRepository
{
    /**
     * Mencari potongan pengetahuan yang relevan dengan pertanyaan pengguna.
     */
    public function search(string $query, int $limit = 5): Collection
    {
        return KnowledgeChunk::whereFullText(['title', 'content'], $query)
            ->where('is_published', true)
            ->limit($limit)
            ->get();
    }
}