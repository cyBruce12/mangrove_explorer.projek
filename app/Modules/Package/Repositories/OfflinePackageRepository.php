<?php

namespace App\Modules\Package\Repositories;

use App\Models\OfflinePackage;
use App\Models\Route;

class OfflinePackageRepository
{
    public function getLatestVersion(?int $routeId): int
    {
        $latest = OfflinePackage::where('route_id', $routeId)
            ->where('status', 'ready')
            ->max('version');

        return ($latest ?? 0) + 1;
    }

    public function createBuildingPackage(?int $routeId, int $version): OfflinePackage
    {
        return OfflinePackage::create([
            'route_id' => $routeId,
            'version' => $version,
            'file_path' => '', // Diisi setelah file selesai dibuat
            'size_bytes' => 0,
            'sha256' => '',
            'status' => 'building',
        ]);
    }

    public function markAsReady(OfflinePackage $package, string $path, int $size, string $sha256): void
    {
        $package->update([
            'file_path' => $path,
            'size_bytes' => $size,
            'sha256' => $sha256,
            'status' => 'ready',
            'built_at' => now(),
        ]);
    }

    public function markAsFailed(OfflinePackage $package): void
    {
        $package->update(['status' => 'failed']);
    }
}