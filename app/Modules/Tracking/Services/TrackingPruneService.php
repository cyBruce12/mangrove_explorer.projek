<?php

namespace App\Modules\Tracking\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TrackingPruneService
{
    /**
     * Menambahkan partisi bulan depan untuk location_logs.
     */
    public function addNextMonthPartition(): void
    {
        $nextMonth = Carbon::now()->addMonth();
        $partitionName = 'p' . $nextMonth->format('Y_m');
        $maxDate = $nextMonth->copy()->addMonth()->startOfMonth()->format('Y-m-d');

        try {
            DB::statement("
                ALTER TABLE location_logs REORGANIZE PARTITION pmax INTO (
                    PARTITION {$partitionName} VALUES LESS THAN ('{$maxDate}'),
                    PARTITION pmax VALUES LESS THAN (MAXVALUE)
                )
            ");
        } catch (\Exception $e) {
            // Partisi mungkin sudah ada
        }
    }

    /**
     * Menghapus data lokasi yang lebih lama dari 90 hari.
     */
    public function pruneOldLogs(int $days = 90): int
    {
        return DB::table('location_logs')
            ->where('recorded_at', '<', now()->subDays($days))
            ->delete();
    }
}