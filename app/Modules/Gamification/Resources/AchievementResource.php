<?php

namespace App\Modules\Gamification\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AchievementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'icon_url' => $this->icon_url,
            'rule' => $this->rule,
            'awarded_at' => $this->awarded_at?->toIso8601String(),
        ];
    }
}