<?php

namespace App\Modules\Admin\Controllers;

use App\Models\AuditLog;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;

class AuditLogController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $logs = AuditLog::with('user:id,name')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return $this->success($logs);
    }
}