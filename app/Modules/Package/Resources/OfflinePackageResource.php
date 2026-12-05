<?php

namespace App\Modules\Package\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfflinePackageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'version' => $this->version,
            'size_bytes' => $this->size_bytes,
            'sha256' => $this->sha256,
            'status' => $this->status,
            'built_at' => $this->built_at?->toIso8601String(),
        ];
    }
}