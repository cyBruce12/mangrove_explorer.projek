<?php

namespace App\Modules\Visit\Repositories;

use Illuminate\Support\Facades\DB;
use App\Support\Geo;
use Illuminate\Support\Str;

class LocationLogRepository
{
    public function upsertBatch(int $visitId, array $locations): void
    {
        $now = now();
        $rows = array_map(function ($loc) use ($visitId, $now) {
            $lng = (float) $loc['lng'];
            $lat = (float) $loc['lat'];
            if (!is_finite($lng) || !is_finite($lat) || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
                throw new \InvalidArgumentException('Koordinat GPS tidak valid.');
            }
            $clientUuid = $loc['client_uid'] ?? $loc['client_uuid'] ?? (string) Str::uuid();
            $wkt = Geo::toWkt($lng, $lat);
            return [
                'visit_session_id' => $visitId,
                'client_uuid' => $clientUuid,
                'location' => DB::raw("ST_GeomFromText('" . addslashes($wkt) . "', 4326, 'axis-order=long-lat')"),
                'accuracy_m' => isset($loc['accuracy_m']) ? (float) $loc['accuracy_m'] : null,
                'snapped_progress_m' => isset($loc['snapped_progress_m']) ? (int) $loc['snapped_progress_m'] : null,
                'recorded_at' => $loc['recorded_at'],
                'received_at' => $now,
            ];
        }, $locations);

        DB::table('location_logs')->insertOrIgnore($rows);
    }
}
