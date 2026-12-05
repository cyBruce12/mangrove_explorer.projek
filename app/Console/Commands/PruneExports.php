<?php

namespace App\Console\Commands;

use App\Models\ResearchExport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PruneExports extends Command
{
    protected $signature = 'research:prune-exports {--days=7 : Retensi file ekspor}';
    protected $description = 'Menghapus file ekspor riset yang lebih lama dari 7 hari';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $threshold = now()->subDays($days);

        $expired = ResearchExport::where('created_at', '<', $threshold)
            ->whereNotNull('file_path')
            ->get();

        $count = 0;
        foreach ($expired as $export) {
            if (Storage::exists($export->file_path)) {
                Storage::delete($export->file_path);
            }
            $export->update(['file_path' => null, 'status' => 'failed']);
            $count++;
        }

        $this->info("{$count} file ekspor lama dihapus.");
        return Command::SUCCESS;
    }
}