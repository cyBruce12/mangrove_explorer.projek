<?php

namespace App\Modules\Package\Services;

use App\Models\Route;
use App\Modules\Package\Repositories\OfflinePackageRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use ZipArchive;
use Exception;

class PackageBuildService
{
    public function __construct(
        protected OfflinePackageRepository $repository
    ) {}

    /**
     * Membangun paket offline untuk rute tertentu, atau seluruh kawasan (null).
     */
    public function build(?int $routeId): void
    {
        $version = $this->repository->getLatestVersion($routeId);
        $package = $this->repository->createBuildingPackage($routeId, $version);

        try {
            // 1. Kumpulkan Data
            $manifest = $this->generateManifest($routeId);
            
            // 2. Buat File ZIP Sementara
            $tempZipPath = storage_path("app/temp/package_{$package->id}.zip");
            
            // Pastikan folder temp ada
            if (!File::exists(storage_path('app/temp'))) {
                File::makeDirectory(storage_path('app/temp'), 0755, true);
            }

            $zip = new ZipArchive();
            if ($zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new Exception("Gagal membuat file ZIP.");
            }

            // Masukkan manifest.json ke dalam ZIP
            $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT));
            
            // (Opsional) Masukkan file GeoJSON Rute jika ada
            if ($routeId) {
                $route = Route::with('segments.segment')->find($routeId);
                if ($route) {
                    $geojson = $this->generateRouteGeoJson($route);
                    $zip->addFromString("routes/{$route->code}.geojson", json_encode($geojson));
                }
            }

            $zip->close();

            // 3. Hitung Hash dan Ukuran
            $size = filesize($tempZipPath);
            $sha256 = hash_file('sha256', $tempZipPath);

            // 4. Pindahkan ke Storage (S3 / Local)
            $storagePath = "packages/r-{$routeId}-v{$version}.zip";
            Storage::disk('local')->put($storagePath, file_get_contents($tempZipPath));

            // 5. Update Database
            $this->repository->markAsReady($package, $storagePath, $size, $sha256);

            // Hapus file temporary
            File::delete($tempZipPath);

        } catch (Exception $e) {
            $this->repository->markAsFailed($package);
            throw $e;
        }
    }

    protected function generateManifest(?int $routeId): array
    {
        // Di Tahap 5, kita akan mengambil data POI, Spesies, dan FAQ
        return [
            'version' => now()->timestamp,
            'generated_at' => now()->toIso8601String(),
            'route_id' => $routeId,
            'pois' => [], // Placeholder
            'species' => [], // Placeholder
            'faqs' => [], // Placeholder
        ];
    }

    protected function generateRouteGeoJson(Route $route): array
    {
        // Placeholder untuk konversi spasial ke GeoJSON
        return [
            'type' => 'FeatureCollection',
            'features' => []
        ];
    }
}