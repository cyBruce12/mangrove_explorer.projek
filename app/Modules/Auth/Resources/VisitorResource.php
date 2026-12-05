<?php

namespace App\Modules\Auth\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'origin_city' => $this->origin_city,
            'organization' => $this->organization,
            'visit_purpose_id' => $this->visit_purpose_id,
            'party_size' => $this->group_members ? count($this->group_members) + 1 : 1,
            'group_members' => $this->group_members ?? [],
            'status' => $this->status,
        ];
    }
}