<?php

namespace App\Modules\Package\Controllers;

use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;

class PackageController extends Controller
{
    use ApiResponse;

    /**
     * Endpoint untuk memicu pembuatan paket (Tahap 5).
     */
    public function publish()
    {
        return $this->success(['message' => 'Fitur publish paket akan tersedia di Tahap 5.']);
    }
}