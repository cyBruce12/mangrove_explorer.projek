<?php

namespace App\Modules\Visit\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'status' => $this->status,
            'gate' => $this->whenLoaded('gate', fn() => [
                'code' => $this->gate->code,
                'name' => $this->gate->name,
            ]),
            'checked_in_at' => $this->checked_in_at?->toIso8601String(),
            'party_size' => $this->party_size,
            'group_members' => $this->group_members ?? [],
            'route_id' => $this->route_id,
            'checkout_warning_at' => $this->checkout_warning_at?->toIso8601String(),
            'checkout_warning_message' => $this->checkout_warning_message,
        ];
    }
}