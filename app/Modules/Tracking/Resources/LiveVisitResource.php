<?php

namespace App\Modules\Tracking\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LiveVisitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this['uuid'],
            'user_name' => $this['user_name'],
            'route_name' => $this['route_name'],
            'status' => $this['status'],
            'position' => [
                'lat' => $this['lat'],
                'lng' => $this['lng'],
            ],
            'last_seen_at' => $this['last_seen_at'],
            'seconds_since_seen' => $this['seconds_since_seen'] ?? 0,
            'is_offline' => (bool) ($this['is_offline'] ?? false),
        ];
    }
}