<?php

namespace App\Modules\Ai\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'answer' => $this->resource['answer'],
            'sources' => $this->resource['sources'] ?? [],
            'timestamp' => now()->toIso8601String(),
        ];
    }
}