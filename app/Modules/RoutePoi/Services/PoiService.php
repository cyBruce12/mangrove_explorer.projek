<?php

namespace App\Modules\RoutePoi\Services;

use App\Models\Poi;

class PoiService
{
    public function getPoiDetail(string|int $identifier): Poi
    {
        $clean = preg_replace('/^MG-POI[:\-]/i', '', trim((string)$identifier));

        $poi = Poi::with('media', 'species')
            ->where(function($q) use ($identifier, $clean) {
                if (is_numeric($identifier)) {
                    $q->where('id', $identifier)
                      ->orWhere('code', $identifier)
                      ->orWhere('code', $clean);
                } else {
                    $q->where('code', $identifier)
                      ->orWhere('code', $clean);
                }
            })
            ->first();

        if (!$poi) {
            abort(404, 'Titik POI tidak ditemukan.');
        }

        return $poi;
    }
}