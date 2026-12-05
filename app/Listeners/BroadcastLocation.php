<?php

namespace App\Listeners;

use App\Events\LocationUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Cache;

class BroadcastLocation implements ShouldQueue
{
    /**
     * Handle event.
     */
    public function handle(LocationUpdated $event): void
    {
        $visit = $event->visit;

        // Simpan posisi terakhir ke Redis (Cache)
        // Agar Peta Live bisa membacanya dengan cepat tanpa query MySQL.
        Cache::put(
            "live_visit:{$visit->uuid}",
            [
                'uuid' => $visit->uuid,
                'user_name' => $visit->user->name,
                'lat' => $visit->last_position?->latitude,
                'lng' => $visit->last_position?->longitude,
                'status' => $visit->status,
                'last_seen_at' => now()->toIso8601String(),
            ],
            now()->addMinutes(15)
        );
    }
}