<?php

namespace App\Modules\Tracking\Repositories;

use App\Models\VisitSession;
use Illuminate\Support\Facades\DB;

class LiveVisitRepository
{
    /**
     * Ambil semua sesi aktif beserta posisi terakhirnya.
     * Sesuai arsitektur: Peta live dibaca dari visit_sessions.last_position.
     */
    public function getActiveVisits()
    {
        return VisitSession::with([
                'user:id,uuid,name',
                'route:id,code,name',
                'gate:id,code,name',
                'sosEvents' => fn($q) => $q->whereIn('status', ['open', 'dispatched'])->latest()
            ])
            ->whereIn('status', ['checked_in', 'in_progress'])
            ->whereDate('checked_in_at', today())
            ->get()
            ->map(function ($visit) {
                $hasOpenSos = $visit->sosEvents->isNotEmpty();
                $lat = $visit->last_position ? $visit->last_position->latitude : null;
                $lng = $visit->last_position ? $visit->last_position->longitude : null;

                // Fallback jika last_position belum tercatat tapi ada log lokasi
                if (!$lat || !$lng) {
                    $latestLog = DB::table('location_logs')
                        ->where('visit_session_id', $visit->id)
                        ->orderByDesc('recorded_at')
                        ->first();
                    if ($latestLog && $latestLog->location) {
                        if (preg_match('/POINT\(([-0-9.]+)\s+([-0-9.]+)\)/', $latestLog->location, $m)) {
                            $lng = (float) $m[1];
                            $lat = (float) $m[2];
                        }
                    }
                }

                // Fallback koordinat gerbang/gazebo mangrove Dumai agar selalu muncul di peta
                if (!$lat || !$lng) {
                    $lat = 1.488907;
                    $lng = 102.083226;
                }

                $lastSeen = $visit->last_seen_at ?? $visit->updated_at ?? $visit->checked_in_at;
                $secondsSinceSeen = $lastSeen ? max(0, (int) $lastSeen->diffInSeconds(now(), false)) : 999;
                $isOffline = $secondsSinceSeen > 12;

                return [
                    'uuid' => $visit->uuid,
                    'user_name' => $visit->user?->name ?? 'Pengunjung',
                    'route_name' => $visit->route?->name ?? 'Menjelajah Kawasan',
                    'status' => $hasOpenSos ? 'sos' : $visit->status,
                    'lat' => (float) $lat,
                    'lng' => (float) $lng,
                    'last_seen_at' => $lastSeen?->toIso8601String(),
                    'seconds_since_seen' => $secondsSinceSeen,
                    'is_offline' => $isOffline,
                ];
            });
    }

    /**
     * Ambil jejak (track) lengkap satu sesi dari location_logs.
     */
    public function getVisitTrack(string $visitUuid): array
    {
        $visit = VisitSession::where('uuid', $visitUuid)->firstOrFail();

        $logs = DB::table('location_logs')
            ->where('visit_session_id', $visit->id)
            ->orderBy('recorded_at')
            ->get(['location', 'recorded_at']);

        $coordinates = $logs->map(function ($log) {
            preg_match('/POINT\(([-0-9.]+)\s+([-0-9.]+)\)/', $log->location, $m);
            return [(float) $m[1], (float) $m[2]];
        });

        return [
            'type' => 'Feature',
            'geometry' => ['type' => 'LineString', 'coordinates' => $coordinates],
            'properties' => ['visit_uuid' => $visitUuid],
        ];
    }
}
