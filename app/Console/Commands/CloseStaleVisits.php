<?php

namespace App\Console\Commands;

use App\Models\VisitSession;
use Illuminate\Console\Command;

class CloseStaleVisits extends Command
{
    protected $signature = 'visits:close-stale {--hours=6 : Batas jam tanpa aktivitas}';
    protected $description = 'Menandai sesi yang menggantung (tanpa posisi > 6 jam) sebagai abandoned';

    public function handle(): int
    {
        $hours = (int) $this->option('hours');
        $threshold = now()->subHours($hours);
        $mancingThreshold = now()->subHours(12); // Batas khusus pemancing: hingga 12 jam

        $count = VisitSession::whereIn('status', ['checked_in', 'in_progress'])
            ->where(function ($query) use ($threshold, $mancingThreshold) {
                // 1. Pengunjung umum (bukan pemancing)
                $query->where(function ($q) use ($threshold) {
                    $q->whereDoesntHave('route', fn($rq) => $rq->where('code', 'R-MANCING'))
                      ->where(function ($sub) use ($threshold) {
                          $sub->where('last_seen_at', '<', $threshold)
                              ->orWhere(function ($q2) use ($threshold) {
                                  $q2->whereNull('last_seen_at')
                                     ->where('checked_in_at', '<', $threshold);
                              });
                      });
                })
                // 2. Khusus pemancing: toleransi lebih panjang (12 jam)
                ->orWhere(function ($q) use ($mancingThreshold) {
                    $q->whereHas('route', fn($rq) => $rq->where('code', 'R-MANCING'))
                      ->where(function ($sub) use ($mancingThreshold) {
                          $sub->where('last_seen_at', '<', $mancingThreshold)
                              ->orWhere(function ($q2) use ($mancingThreshold) {
                                  $q2->whereNull('last_seen_at')
                                     ->where('checked_in_at', '<', $mancingThreshold);
                              });
                      });
                });
            })
            ->update([
                'status' => 'abandoned',
                'ended_at' => now(),
            ]);

        $this->info("{$count} sesi menggantung ditutup (status: abandoned).");
        return Command::SUCCESS;
    }
}
