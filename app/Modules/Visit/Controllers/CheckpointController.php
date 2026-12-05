<?php

namespace App\Modules\Visit\Controllers;

use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class CheckpointController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request)
    {
        // Logika scan checkpoint (QR tiang) akan diimplementasikan di Tahap 3/4
        return $this->success(['message' => 'Checkpoint scan diterima.']);
    }
}