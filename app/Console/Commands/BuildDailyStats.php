<?php

namespace App\Console\Commands;

use App\Models\DailyStat;
use App\Models\VisitSession;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BuildDailyStats extends Command
{
    protected $signature = 'stats:build-daily {--date= : Tanggal (Y-m-d), default kemarin}';
    protected $description = 'Membangun ringkasan harian (daily_stats)';

    public function handle(): int
    {
        $date = $this->option('date') 
            ? \Carbon\Carbon::parse($this->option('date')) 
            : now()->subDay();

        $this->info("Membangun statistik untuk tanggal: {$date->toDateString()}");

        // 1. Statistik keseluruhan (seluruh kawasan)
        $totalVisits = VisitSession::whereDate('checked_in_at', $date)->count();
        $totalDistance = VisitSession::whereDate('checked_in_at', $date)->sum('distance_m');
        
        DailyStat::updateOrCreate(
            ['stat_date' => $date->toDateString(), 'route_id' => null],
            [
                'total_visits' => $totalVisits,
                'total_distance_m' => $totalDistance,
                'total_duration_min' => 0,
            ]
        );

        // 2. Statistik per rute
        $perRoute = VisitSession::whereDate('checked_in_at', $date)
            ->whereNotNull('route_id')
            ->select('route_id', DB::raw('count(*) as total'), DB::raw('sum(distance_m) as distance'))
            ->groupBy('route_id')
            ->get();

        foreach ($perRoute as $row) {
            DailyStat::updateOrCreate(
                ['stat_date' => $date->toDateString(), 'route_id' => $row->route_id],
                [
                    'total_visits' => $row->total,
                    'total_distance_m' => $row->distance ?? 0,
                    'total_duration_min' => 0,
                ]
            );
        }

        $this->info("Statistik harian untuk {$date->toDateString()} selesai.");
        return Command::SUCCESS;
    }
}