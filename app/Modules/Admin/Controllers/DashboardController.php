<?php

namespace App\Modules\Admin\Controllers;

use App\Models\VisitSession;
use App\Models\SosEvent;
use App\Models\Alert;
use App\Models\Route;
use App\Models\User;
use App\Services\GateQrService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected GateQrService $gateQrService
    ) {}

    public function index()
    {
        $visitorsToday = VisitSession::whereDate('created_at', today())->distinct('user_id')->count('user_id');
        $activeSessions = VisitSession::whereIn('status', ['checked_in', 'in_progress'])
            ->whereDate('checked_in_at', today())
            ->count();
        $openSos = SosEvent::where('status', 'open')->count();

        $stats = [
            'today_visits'    => $visitorsToday,
            'active_sessions' => $activeSessions,
            'open_sos'        => $openSos,
        ];

        // Dapatkan QR aktif untuk loket gerbang masuk
        $gateQr = $this->gateQrService->getActiveQr();

        return view('admin.dashboard', compact('visitorsToday', 'activeSessions', 'openSos', 'stats', 'gateQr'));
    }

    /**
     * API untuk mengambil data QR Gate yang sedang aktif
     */
    public function getGateQr()
    {
        $qr = $this->gateQrService->getActiveQr();

        return response()->json([
            'success'            => true,
            'id'                 => $qr->id,
            'token'              => $qr->plain_token,
            'gate_code'          => $qr->gate?->code ?? 'GT-01',
            'gate_name'          => $qr->gate?->name ?? 'Gerbang Utama',
            'expires_at'         => $qr->expires_at->toIso8601String(),
            'expires_in_seconds' => max(0, now()->diffInSeconds($qr->expires_at, false)),
        ]);
    }

    /**
     * API untuk meregenerasi (membuat baru) QR Gate secara manual dari tombol admin
     */
    public function rotateGateQr()
    {
        $qr = $this->gateQrService->generateNewQr();

        return response()->json([
            'success'            => true,
            'message'            => 'QR Code baru berhasil digenerate.',
            'id'                 => $qr->id,
            'token'              => $qr->plain_token,
            'gate_code'          => $qr->gate?->code ?? 'GT-01',
            'gate_name'          => $qr->gate?->name ?? 'Gerbang Utama',
            'expires_at'         => $qr->expires_at->toIso8601String(),
            'expires_in_seconds' => max(0, now()->diffInSeconds($qr->expires_at, false)),
        ]);
    }

    /**
     * API untuk mendeteksi apakah token yang sedang ditampilkan sudah di-scan pengunjung
     */
    public function checkGateQrStatus(Request $request)
    {
        $token = $request->query('token');
        if (!$token) {
            return response()->json(['error' => 'Parameter token wajib diisi'], 400);
        }

        $result = $this->gateQrService->checkStatus($token);

        return response()->json($result);
    }

    public function summary()
    {
        return $this->success([
            'active_visits' => VisitSession::whereIn('status', ['checked_in', 'in_progress'])->count(),
            'today_visits'  => VisitSession::whereDate('created_at', today())->count(),
            'open_alerts'   => Alert::where('status', 'open')->count(),
            'total_routes'  => Route::where('status', 'published')->count(),
            'total_users'   => User::where('status', 'active')->count(),
        ]);
    }
}
