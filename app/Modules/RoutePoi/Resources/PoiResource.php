<?php

namespace App\Modules\RoutePoi\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PoiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $galleryImages = $this->media->where('type', 'image')->pluck('url')->all();
        $allImages = array_values(array_unique(array_filter(array_merge([$this->cover_url], $galleryImages))));

        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'cover_url' => $this->cover_url,
            'images' => $allImages,
            'radius_m' => $this->radius_m,
            'location' => [
                'lat' => $this->location?->latitude,
                'lng' => $this->location?->longitude,
            ],
            'media' => $this->media->map(fn($m) => [
                'id' => $m->id,
                'type' => $m->type,
                'url' => $m->url,
                'caption' => $m->caption,
            ]),
        ];
    }
}