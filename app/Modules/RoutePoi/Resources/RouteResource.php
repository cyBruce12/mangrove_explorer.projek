<?php

namespace App\Modules\RoutePoi\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RouteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $mainImg = $this->cover_url;
        $gallery = is_array($this->gallery_images) ? $this->gallery_images : [];
        $allImages = array_values(array_unique(array_filter(array_merge([$mainImg], $gallery))));

        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'difficulty' => $this->difficulty,
            'distance_m' => $this->distance_m,
            'est_minutes' => $this->est_minutes,
            'max_duration_min' => $this->max_duration_min,
            'cover_url' => $mainImg,
            'images' => $allImages,
            'version' => $this->version,
            // Jika relasi POI dimuat
            'pois' => PoiResource::collection($this->whenLoaded('pois')),
        ];
    }
}