<?php

namespace App\Modules\RoutePoi\Controllers;

use App\Models\OfflinePackage;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class RoutePackageController extends Controller
{
    use ApiResponse;

    public function show(int $routeId)
    {
        $package = OfflinePackage::where('route_id', $routeId)
            ->where('status', 'ready')
            ->orderBy('version', 'desc')
            ->first();

        if (!$package) {
            return $this->error('NOT_FOUND', 'Paket offline belum tersedia untuk rute ini.', [], 404);
        }

        // Buat URL bertanda tangan (berlaku 1 jam)
        $url = Storage::temporaryUrl(
            $package->file_path,
            now()->addHour()
        );

        return $this->success([
            'version' => $package->version,
            'size_bytes' => $package->size_bytes,
            'sha256' => $package->sha256,
            'download_url' => $url,
            'expires_in_seconds' => 3600,
        ]);
    }
}