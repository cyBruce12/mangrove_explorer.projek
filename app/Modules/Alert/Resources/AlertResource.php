<?php

namespace App\Modules\Alert\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlertResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'severity' => $this->severity,
            'status' => $this->status,
            'title' => $this->title,
            'message' => $this->message,
            'visit_uuid' => $this->visitSession?->uuid,
            'user_name' => $this->visitSession?->user?->name,
            'assigned_to' => $this->assignedTo?->name,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}