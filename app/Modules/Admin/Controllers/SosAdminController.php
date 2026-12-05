<?php

namespace App\Modules\Admin\Controllers;

use App\Models\SosEvent;
use Illuminate\Routing\Controller;

class SosAdminController extends Controller
{
    public function index()
    {
        // Ambil semua event SOS beserta relasi user dan visit session
        $sosEvents = SosEvent::with(['visitSession.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.sos.index', compact('sosEvents'));
    }
}