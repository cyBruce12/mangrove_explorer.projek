<?php

namespace App\Modules\Admin\Controllers;

use App\Models\VisitSession;
use App\Modules\Visit\Resources\VisitResource;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class VisitAdminController extends Controller
{
    use ApiResponse;

    private function ensurePurposeColumn(): void
    {
        if (Schema::hasTable('visit_sessions') && !Schema::hasColumn('visit_sessions', 'visit_purpose_id')) {
            Schema::table('visit_sessions', function (Blueprint $table) {
                $table->foreignId('visit_purpose_id')->nullable()->after('route_id')->constrained('visit_purposes')->nullOnDelete();
            });
        }
    }

    public function index(Request $request)
    {
        $visits = VisitSession::with(['user:id,name', 'route:id,name', 'gate:id,name'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->date, fn($q, $d) => $q->whereDate('checked_in_at', $d))
            ->orderBy('checked_in_at', 'desc')
            ->paginate(20);

        return $this->success(VisitResource::collection($visits));
    }

    public function show(string $uuid)
    {
        $visit = VisitSession::with(['user', 'route', 'gate', 'poiVisits.poi'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        return $this->success(new VisitResource($visit));
    }

    public function indexWeb(Request $request)
    {
        $this->ensurePurposeColumn();

        $visits = VisitSession::with([
            'user:id,name,origin_city,organization,visit_purpose_id', 
            'user.visitPurpose:id,name',
            'visitPurpose:id,name',
            'route:id,name,code'
        ])
        ->orderBy('checked_in_at', 'desc')
        ->paginate(20);

        return view('admin.visits.index', compact('visits'));
    }

    public function showWeb(string $uuid)
    {
        $this->ensurePurposeColumn();

        $visit = VisitSession::with([
            'user.visitPurpose',
            'visitPurpose',
            'route',
            'gate',
            'poiVisits.poi',
            'locationLogs' => fn($q) => $q->latest('recorded_at')->limit(10),
            'alerts',
            'sosEvents',
        ])
        ->where('uuid', $uuid)
        ->firstOrFail();

        // Hitung durasi kunjungan secara presisi
        $startTime = $visit->checked_in_at ? Carbon::parse($visit->checked_in_at) : ($visit->created_at ? Carbon::parse($visit->created_at) : null);
        $endTime = $visit->ended_at ? Carbon::parse($visit->ended_at) : null;

        $durationFormatted = '-';
        if ($startTime) {
            $refTime = $endTime ?? now();
            $diffMinutes = $startTime->diffInMinutes($refTime);
            $hours = floor($diffMinutes / 60);
            $minutes = $diffMinutes % 60;
            
            if ($hours > 0) {
                $durationFormatted = "{$hours} jam {$minutes} menit";
            } else {
                $durationFormatted = "{$minutes} menit";
            }

            if (!$visit->ended_at && in_array($visit->status, ['checked_in', 'in_progress'])) {
                $durationFormatted .= ' (Sedang Berjalan)';
            }
        }

        // Ambil seluruh sesi penjelajahan pengunjung ini pada hari yang sama (misal Jalur 1 jam 08:00, Jalur 2 jam 12:00)
        $sameDaySessions = VisitSession::with('route', 'gate', 'visitPurpose')
            ->where('user_id', $visit->user_id)
            ->whereDate('checked_in_at', Carbon::parse($visit->checked_in_at)->toDateString())
            ->orderBy('checked_in_at', 'asc')
            ->get();

        return view('admin.visits.show', compact('visit', 'durationFormatted', 'sameDaySessions'));
    }
}
