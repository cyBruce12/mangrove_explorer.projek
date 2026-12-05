<?php

namespace App\Modules\Research\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResearchVisitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'total_visits' => $this->resource['total_visits'] ?? 0,
            'total_distance_m' => $this->resource['total_distance_m'] ?? 0,
            'avg_duration_min' => $this->resource['avg_duration_min'] ?? 0,
            'by_purpose' => $this->resource['by_purpose'] ?? [],
            'anonymized' => true,
        ];
    }
}