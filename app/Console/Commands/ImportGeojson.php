<?php

namespace App\Console\Commands;

use App\Modules\Admin\Services\GeoJsonImportService;
use Illuminate\Console\Command;

class ImportGeojson extends Command
{
    protected $signature = 'geojson:import {file : Path ke file GeoJSON}';
    protected $description = 'Mengimpor file GeoJSON hasil QGIS ke database';

    public function handle(GeoJsonImportService $service): int
    {
        $path = $this->argument('file');

        if (!file_exists($path)) {
            $this->error("File tidak ditemukan: {$path}");
            return Command::FAILURE;
        }

        try {
            $this->info("Mengimpor: {$path}");
            $service->import($path);
            $this->info('Impor berhasil.');
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Impor gagal: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}