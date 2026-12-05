<?php

namespace App\Modules\Visit\Services;

use App\Models\VisitSession;
use App\Models\PoiVisit;
use App\Modules\Visit\Repositories\LocationLogRepository;
use Illuminate\Support\Facades\DB;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Enums\Srid;
use Illuminate\Support\Str;

class SyncService
{
    public function __construct(
        protected LocationLogRepository $locationRepo
    ) {}

    public function sync(array $data, ?int $userId = null): array
    {
        $query = VisitSession::where('uuid', $data['visit_uid']);
        if ($userId !== null) {
            $query->where('user_id', $userId);
        }
        $visit = $query->firstOrFail();
        $accepted = [];
        $duplicates = [];

        DB::transaction(function () use ($data, $visit, &$accepted, &$duplicates) {
            // 1. Proses Locations (Batch 500)
            if (!empty($data['locations'])) {
                $this->locationRepo->upsertBatch($visit->id, $data['locations']);
                
                // Update last_position di visit_sessions
                $lastLoc = end($data['locations']);
                $visit->update([
                    'last_position' => new Point($lastLoc['lat'], $lastLoc['lng'], Srid::WGS84), 
                    'last_seen_at' => now(),
                ]);
                $accepted['locations'] = count($data['locations']);
            } else {
                // Heartbeat / sinyal kontak saat pengunjung kembali online
                $visit->update([
                    'last_seen_at' => now(),
                ]);
            }

            // 2. Proses POI Visits (Idempotent via client_uuid)
            if (!empty($data['poi_visits'])) {
                foreach ($data['poi_visits'] as $poi) {
                    $poiClientUuid = $poi['client_uid'] ?? $poi['client_uuid'] ?? (string) Str::uuid();
                    $exists = PoiVisit::where('client_uuid', $poiClientUuid)->exists();
                    if (!$exists) {
                        $poiModel = \App\Models\Poi::where('code', $poi['poi_code'])->first();
                        if ($poiModel) {
                            PoiVisit::create([
                                'visit_session_id' => $visit->id,
                                'poi_id' => $poiModel->id,
                                'client_uuid' => $poiClientUuid,
                                'method' => 'geofence',
                                'visited_at' => $poi['visited_at'],
                            ]);
                            $accepted['poi_visits'][] = $poiClientUuid;
                        }
                    } else {
                        $duplicates['poi_visits'][] = $poiClientUuid;
                    }
                }
            }
        });

        return [
            'accepted' => $accepted,
            'duplicates' => $duplicates,
            'rejected' => [],
        ];
    }
}
