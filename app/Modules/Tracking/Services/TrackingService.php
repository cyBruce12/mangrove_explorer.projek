<?php

namespace App\Modules\Tracking\Services;

use App\Models\VisitSession;
use App\Events\LocationUpdated;
use MatanYadaev\EloquentSpatial\Objects\Point;

class TrackingService
{
    /**
     * Update posisi terakhir sesi (dipanggil setelah Sync).
     */
    public function updatePosition(VisitSession $visit, float $lat, float $lng): void
    {
        $visit->update([
            'last_position' => new Point($lat, $lng, 4326),
            'last_seen_at' => now(),
        ]);

        // Siarkan ke channel private-live via Reverb
        broadcast(new LocationUpdated($visit))->toOthers();
    }
}