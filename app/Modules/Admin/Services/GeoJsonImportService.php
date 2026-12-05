<?php

namespace App\Modules\Admin\Services;

use App\Models\RouteNode;
use App\Models\RouteSegment;
use App\Models\Poi;
use Illuminate\Support\Facades\DB;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\LineString;

class GeoJsonImportService
{
    /**
     * Impor file GeoJSON hasil QGIS.
     */
    public function import(string $filePath): void
    {
        $geojson = json_decode(file_get_contents($filePath), true);

        if (!isset($geojson['features'])) {
            throw new \Exception("Format GeoJSON tidak valid.");
        }

        DB::transaction(function () use ($geojson) {
            foreach ($geojson['features'] as $feature) {
                $type = $feature['geometry']['type'];
                
                match ($type) {
                    'Point' => $this->importPoint($feature),
                    'LineString' => $this->importLineString($feature),
                    default => null,
                };
            }
        });
    }

    protected function importPoint(array $feature): void
    {
        $coords = $feature['geometry']['coordinates'];
        $props = $feature['properties'];

        Poi::updateOrCreate(
            ['code' => $props['code'] ?? uniqid('POI-')],
            [
                'name' => $props['name'] ?? 'POI Import',
                'description' => $props['description'] ?? null,
                'location' => new Point($coords[1], $coords[0], 4326),
                'radius_m' => $props['radius_m'] ?? 20,
                'category' => $props['category'] ?? 'edukasi',
                'status' => 'draft',
            ]
        );
    }

    protected function importLineString(array $feature): void
    {
        // Placeholder implementasi segmen
    }
}