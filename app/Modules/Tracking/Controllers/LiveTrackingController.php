<?php

namespace App\Modules\Tracking\Controllers;

use App\Modules\Tracking\Repositories\LiveVisitRepository;
use App\Modules\Tracking\Resources\LiveVisitResource;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\VisitSession;

class LiveTrackingController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected LiveVisitRepository $repository
    ) {}

    /**
     * GET /api/v1/admin/live/visits
     * Daftar pengunjung aktif beserta posisi terakhir.
     */
    public function index()
    {
        $visits = $this->repository->getActiveVisits();
        return $this->success(LiveVisitResource::collection($visits));
    }

    /**
     * GET /api/v1/admin/live/visits/{uuid}/track
     * Jejak GeoJSON satu sesi (untuk dasbor).
     */
    public function track(string $uuid)
    {
        $geojson = $this->repository->getVisitTrack($uuid);
        return $this->success($geojson);
    }

    /**
     * POST /api/v1/admin/live/visits/{uuid}/warn
     * Mengirim peringatan ke HP pengguna untuk segera check-out.
     */
    public function warn(Request $request, string $uuid)
    {
        $session = VisitSession::where('uuid', $uuid)->firstOrFail();

        $message = $request->input('message') 
            ?: 'Waktu jelajah Anda telah berakhir atau terdeteksi di luar area rute. Mohon segera selesaikan kunjungan (Check-out) pada aplikasi Anda.';

        $session->update([
            'checkout_warning_at' => now(),
            'checkout_warning_message' => $message,
        ]);

        return $this->success([
            'uuid' => $session->uuid,
            'warning_sent' => true,
            'message' => 'Peringatan checkout berhasil dikirimkan ke layar HP pengunjung.'
        ]);
    }

    /**
     * POST /api/v1/admin/live/visits/{uuid}/force-checkout
     * Admin mematikan sesi kunjungan pengunjung secara paksa.
     */
    public function forceCheckout(Request $request, string $uuid)
    {
        $session = VisitSession::where('uuid', $uuid)->firstOrFail();

        $session->update([
            'status' => 'completed',
            'ended_at' => now(),
            'checkout_warning_message' => 'FORCE_CHECKOUT_BY_ADMIN',
        ]);

        return $this->success([
            'uuid' => $session->uuid,
            'status' => 'completed',
            'message' => 'Sesi kunjungan pengunjung telah berhasil dinonaktifkan (Check-out paksa).'
        ]);
    }
}