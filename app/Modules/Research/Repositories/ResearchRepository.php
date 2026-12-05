<?php

namespace App\Modules\Research\Repositories;

use App\Models\VisitSession;
use Illuminate\Support\Facades\DB;

class ResearchRepository
{
    /**
     * Ringkasan kunjungan teragregasi (anonim).
     */
    public function getVisitSummary(array $filters): array
    {
        $query = VisitSession::where('status', 'completed')
            ->when($filters['date_from'] ?? null, fn($q, $d) => $q->whereDate('checked_in_at', '>=', $d))
            ->when($filters['date_to'] ?? null, fn($q, $d) => $q->whereDate('checked_in_at', '<=', $d))
            ->when($filters['route_id'] ?? null, fn($q, $id) => $q->where('route_id', $id));

        return [
            'total_visits' => $query->count(),
            'total_distance_m' => $query->sum('distance_m'),
            'avg_duration_min' => round($query->avg(DB::raw('TIMESTAMPDIFF(MINUTE, checked_in_at, ended_at)')), 2),
            'by_purpose' => $query->join('users', 'visit_sessions.user_id', '=', 'users.id')
                ->join('visit_purposes', 'users.visit_purpose_id', '=', 'visit_purposes.id')
                ->select('visit_purposes.name', DB::raw('count(*) as total'))
                ->groupBy('visit_purposes.name')
                ->get(),
        ];
    }

    /**
     * Jejak spasial (GeoJSON) yang sudah dibulatkan untuk anonimisasi.
     */
    public function getSpatialTrace(string $visitUuid): array
    {
        $logs = DB::table('location_logs')
            ->join('visit_sessions', 'location_logs.visit_session_id', '=', 'visit_sessions.id')
            ->where('visit_sessions.uuid', $visitUuid)
            ->orderBy('recorded_at')
            ->get(['location']);

        // Bulatkan ke 3 desimal (~110m) untuk privasi
        $coordinates = $logs->map(function ($log) {
            preg_match('/POINT\(([-0-9.]+)\s+([-0-9.]+)\)/', $log->location, $m);
            return [round((float) $m[1], 3), round((float) $m[2], 3)];
        });

        return [
            'type' => 'Feature',
            'geometry' => ['type' => 'LineString', 'coordinates' => $coordinates],
            'properties' => ['anonymized' => true],
        ];
    }
}