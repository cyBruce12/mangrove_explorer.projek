<?php

namespace App\Modules\Ai\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SpeciesResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'species_name' => $this->resource['species_name'],
            'confidence' => $this->resource['confidence'],
            'source' => $this->resource['source'],
            'identified_at' => now()->toIso8601String(),
        ];
    }
}