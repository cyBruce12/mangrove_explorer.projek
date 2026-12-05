<?php

namespace App\Jobs;

use App\Models\ResearchExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ExportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 2;
    public $timeout = 600;

    public function __construct(
        public ResearchExport $export
    ) {
        // Antrean heavy
        $this->onQueue('heavy');
    }

    public function handle(): void
    {
        try {
            $this->export->update(['status' => 'running']);

            // Placeholder: Logika ekspor nyata akan diimplementasikan di Tahap 5
            $path = "research/exports/export-{$this->export->id}.{$this->export->format}";
            
            // Konten kosong sementara
            Storage::put($path, '');

            $this->export->update([
                'status' => 'ready',
                'file_path' => $path,
                'expires_at' => now()->addDays(7),
            ]);

        } catch (\Exception $e) {
            $this->export->update(['status' => 'failed']);
            Log::error("Ekspor gagal: " . $e->getMessage());
            throw $e;
        }
    }
}