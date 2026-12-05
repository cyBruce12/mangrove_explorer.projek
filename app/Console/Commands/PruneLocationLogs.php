<?php

namespace App\Console\Commands;

use App\Modules\Tracking\Services\TrackingPruneService;
use Illuminate\Console\Command;

class PruneLocationLogs extends Command
{
    protected $signature = 'tracking:prune {--days=90 : Retensi data dalam hari}';
    protected $description = 'Menambah partisi bulan depan dan menghapus log lokasi lama';

    public function handle(TrackingPruneService $service): int
    {
        $this->info('Menambahkan partisi bulan depan...');
        $service->addNextMonthPartition();

        $days = (int) $this->option('days');
        $this->info("Menghapus log lokasi lebih dari {$days} hari...");
        $deleted = $service->pruneOldLogs($days);

        $this->info("Selesai. {$deleted} baris log dihapus.");
        return Command::SUCCESS;
    }
}