<?php

namespace App\Modules\Admin\Controllers;

use App\Models\Route as MangroveRoute;
use App\Models\VisitPurpose;
use App\Models\VisitSession;
use App\Services\VisitRecapExporter;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VisitStatsAdminController extends Controller
{
    private function ensureSessionPurposeColumn(): void
    {
        if (Schema::hasTable('visit_sessions') && !Schema::hasColumn('visit_sessions', 'visit_purpose_id')) {
            Schema::table('visit_sessions', function (Blueprint $table) {
                $table->foreignId('visit_purpose_id')
                    ->nullable()
                    ->after('route_id')
                    ->constrained('visit_purposes')
                    ->nullOnDelete();
            });
        }
    }

    private function parseDateOrDefault(?string $value, string $fallback): Carbon
    {
        try {
            if (!empty($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($value))) {
                return Carbon::createFromFormat('Y-m-d', trim($value));
            }
        } catch (\Throwable) {
        }
        return Carbon::createFromFormat('Y-m-d', $fallback);
    }

    private function safeCsvCell(mixed $value): mixed
    {
        if (!is_string($value) || $value === '') {
            return $value;
        }
        if (preg_match('/^[=+\-@\t\r]/', $value)) {
            return "'" . $value;
        }
        return $value;
    }

    /**
     * Tampilan utama Statistik dan Rekapan Kunjungan
     */
    public function indexWeb(Request $request)
    {
        $this->ensureSessionPurposeColumn();

        // 1. Filter parameter
        $defaultFrom = now()->subDays(29)->format('Y-m-d');
        $defaultTo = now()->format('Y-m-d');
        $carbonStart = $this->parseDateOrDefault($request->query('date_from'), $defaultFrom)->startOfDay();
        $carbonEnd = $this->parseDateOrDefault($request->query('date_to'), $defaultTo)->endOfDay();
        $dateFrom = $carbonStart->format('Y-m-d');
        $dateTo = $carbonEnd->format('Y-m-d');
        $routeId = $request->query('route_id');
        $status = $request->query('status');
        $search = $request->query('search');

        // 2. Base Query Kunjungan sesuai filter
        $baseQuery = VisitSession::query()
            ->whereBetween('checked_in_at', [$carbonStart, $carbonEnd])
            ->when($routeId, fn($q) => $q->where('route_id', $routeId))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $escaped = addcslashes((string) $search, '%_\\');
                $q->whereHas('user', function ($uq) use ($escaped) {
                    $uq->where('name', 'like', "%{$escaped}%")
                       ->orWhere('origin_city', 'like', "%{$escaped}%")
                       ->orWhere('organization', 'like', "%{$escaped}%");
                });
            });

        // 3. Ringkasan Metrik (KPIs)
        $totalSessions = (clone $baseQuery)->count();
        
        // Total Pengunjung Unik (Jiwa): dikelompokkan per pengunjung unik agar sesi tracking multi-jalur
        // pada hari yang sama tidak menduplikasi jumlah orang/rombongan
        $totalVisitors = (int) DB::table(function ($query) use ($baseQuery) {
            $query->fromSub(
                (clone $baseQuery)
                    ->select(DB::raw('COALESCE(user_id, id) as unique_visitor_id'), DB::raw('MAX(COALESCE(party_size, 1)) as visitor_party_size'))
                    ->groupByRaw('COALESCE(user_id, id)'),
                'sub_unique_visitors'
            );
        })->sum('visitor_party_size');

        $totalCompleted = (clone $baseQuery)->where('status', 'completed')->count();
        $totalActive = (clone $baseQuery)->whereIn('status', ['checked_in', 'in_progress'])->count();
        $totalSos = (clone $baseQuery)->has('sosEvents')->count();
        $totalDistanceKm = round((clone $baseQuery)->sum('distance_m') / 1000, 2);

        // Hitung rata-rata durasi kunjungan (hanya sesi selesai)
        $completedSessions = (clone $baseQuery)
            ->where('status', 'completed')
            ->whereNotNull('ended_at')
            ->whereNotNull('checked_in_at')
            ->select('checked_in_at', 'ended_at')
            ->get();

        $avgDurationMinutes = 0;
        if ($completedSessions->count() > 0) {
            $totalMinutes = $completedSessions->reduce(function ($carry, $s) {
                return $carry + Carbon::parse($s->checked_in_at)->diffInMinutes(Carbon::parse($s->ended_at));
            }, 0);
            $avgDurationMinutes = round($totalMinutes / $completedSessions->count());
        }

        // 4. Data Tren Kunjungan Harian (Daily Trend - Menghitung Jiwa Unik per Hari)
        $dailyData = DB::table(function ($query) use ($baseQuery) {
            $query->fromSub(
                (clone $baseQuery)
                    ->selectRaw('DATE(checked_in_at) as visit_date, COALESCE(user_id, id) as uid, COUNT(*) as sessions_per_user, MAX(COALESCE(party_size, 1)) as visitors_per_user')
                    ->groupByRaw('DATE(checked_in_at), COALESCE(user_id, id)'),
                'sub_daily_unique'
            );
        })
        ->selectRaw('visit_date, SUM(sessions_per_user) as sessions_count, SUM(visitors_per_user) as visitors_count')
        ->groupBy('visit_date')
        ->orderBy('visit_date', 'asc')
        ->get()
        ->keyBy('visit_date');

        // Lengkapi semua hari dalam rentang tanggal agar grafik kontinu
        $chartLabels = [];
        $chartSessions = [];
        $chartVisitors = [];
        $currentDay = $carbonStart->copy();

        while ($currentDay->lte($carbonEnd)) {
            $dayStr = $currentDay->format('Y-m-d');
            $chartLabels[] = $currentDay->translatedFormat('d M');
            $chartSessions[] = isset($dailyData[$dayStr]) ? (int) $dailyData[$dayStr]->sessions_count : 0;
            $chartVisitors[] = isset($dailyData[$dayStr]) ? (int) $dailyData[$dayStr]->visitors_count : 0;
            $currentDay->addDay();
        }

        // 5. Distribusi Rute Terfavorit
        $routesPopularity = (clone $baseQuery)
            ->whereNotNull('route_id')
            ->select('route_id', DB::raw('COUNT(*) as total_sessions'), DB::raw('SUM(COALESCE(party_size, 1)) as total_visitors'))
            ->groupBy('route_id')
            ->with('route:id,name,code')
            ->get()
            ->map(function ($item) use ($totalSessions) {
                $percentage = $totalSessions > 0 ? round(($item->total_sessions / $totalSessions) * 100, 1) : 0;
                $color = match ($item->route?->code) {
                    'R-EDUKASI' => '#10b981',
                    'R-PETUALANG' => '#3b82f6',
                    'R-MANCING' => '#f59e0b',
                    default => '#059669',
                };
                return [
                    'route_name' => $item->route?->name ?? 'Rute Khusus',
                    'route_code' => $item->route?->code ?? '-',
                    'color' => $color,
                    'sessions' => $item->total_sessions,
                    'visitors' => $item->total_visitors,
                    'percentage' => $percentage,
                ];
            });

        // 6. Distribusi Berdasarkan Tujuan Kunjungan (Per Sesi, fallback ke tujuan registrasi user)
        $purposeCounts = (clone $baseQuery)
            ->leftJoin('users', 'visit_sessions.user_id', '=', 'users.id')
            ->selectRaw('COALESCE(visit_sessions.visit_purpose_id, users.visit_purpose_id) as resolved_purpose_id, COUNT(*) as total')
            ->groupByRaw('COALESCE(visit_sessions.visit_purpose_id, users.visit_purpose_id)')
            ->pluck('total', 'resolved_purpose_id');

        $purposeStats = VisitPurpose::all()->map(function ($purpose) use ($purposeCounts) {
            $purpose->visits_count = (int) ($purposeCounts[$purpose->id] ?? 0);
            return $purpose;
        });

        // 7. Tabel Rekapan Kunjungan (Paginated)
        $visits = (clone $baseQuery)
            ->with([
                'user:id,name,origin_city,organization,visit_purpose_id,group_members',
                'user.visitPurpose:id,name',
                'visitPurpose:id,name',
                'route:id,name,code',
                'gate:id,name',
                'sosEvents' => fn($q) => $q->select('id', 'visit_session_id', 'status', 'category'),
            ])
            ->orderBy('checked_in_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Dropdown data pendukung
        $availableRoutes = MangroveRoute::orderBy('name')->get();

        return view('admin.stats.index', compact(
            'totalSessions',
            'totalVisitors',
            'totalCompleted',
            'totalActive',
            'totalSos',
            'totalDistanceKm',
            'avgDurationMinutes',
            'chartLabels',
            'chartSessions',
            'chartVisitors',
            'routesPopularity',
            'purposeStats',
            'visits',
            'availableRoutes',
            'dateFrom',
            'dateTo',
            'routeId',
            'status',
            'search'
        ));
    }

    /**
     * Ekspor Data Rekapan Kunjungan ke berbagai format (Excel .xlsx, Word .docx, PDF .pdf, CSV .csv)
     */
    public function export(Request $request, VisitRecapExporter $exporter)
    {
        $this->ensureSessionPurposeColumn();

        $format = strtolower((string) $request->query('format', 'csv'));
        if ($format === 'csv') {
            return $this->exportCsv($request);
        }

        $defaultFrom = now()->subDays(29)->format('Y-m-d');
        $defaultTo = now()->format('Y-m-d');
        $carbonStart = $this->parseDateOrDefault($request->query('date_from'), $defaultFrom)->startOfDay();
        $carbonEnd = $this->parseDateOrDefault($request->query('date_to'), $defaultTo)->endOfDay();
        $dateFrom = $carbonStart->format('Y-m-d');
        $dateTo = $carbonEnd->format('Y-m-d');
        $routeId = $request->query('route_id');
        $status = $request->query('status');
        $search = $request->query('search');

        $sessions = VisitSession::query()
            ->with([
                'user:id,name,origin_city,organization,visit_purpose_id,group_members',
                'user.visitPurpose:id,name',
                'visitPurpose:id,name',
                'route:id,name,code',
                'gate:id,name',
                'sosEvents' => fn($q) => $q->select('id', 'visit_session_id', 'status', 'category'),
            ])
            ->whereBetween('checked_in_at', [$carbonStart, $carbonEnd])
            ->when($routeId, fn($q) => $q->where('route_id', $routeId))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $escaped = addcslashes((string) $search, '%_\\');
                $q->whereHas('user', function ($uq) use ($escaped) {
                    $uq->where('name', 'like', "%{$escaped}%")
                       ->orWhere('origin_city', 'like', "%{$escaped}%")
                       ->orWhere('organization', 'like', "%{$escaped}%");
                });
            })
            ->orderBy('checked_in_at', 'desc')
            ->get();

        $rows = $exporter->prepareRows($sessions);

        $totalSessions = $sessions->count();
        $totalVisitors = $sessions->groupBy(fn($s) => $s->user_id ?? $s->id)
            ->sum(fn($group) => (int) $group->max(fn($item) => $item->party_size ?? 1));
        $totalCompleted = $sessions->where('status', 'completed')->count();
        $totalDistanceKm = round($sessions->sum('distance_m') / 1000, 2);

        $completedWithTimes = $sessions->filter(fn($s) => $s->status === 'completed' && $s->checked_in_at && $s->ended_at);
        $avgDuration = $completedWithTimes->count() > 0
            ? round($completedWithTimes->avg(fn($s) => Carbon::parse($s->checked_in_at)->diffInMinutes(Carbon::parse($s->ended_at))))
            : 0;

        $meta = [
            'period' => Carbon::parse($dateFrom)->format('d/m/Y') . ' s/d ' . Carbon::parse($dateTo)->format('d/m/Y'),
            'total_sessions' => $totalSessions,
            'total_visitors' => $totalVisitors,
            'total_completed' => $totalCompleted,
            'total_distance_km' => $totalDistanceKm,
            'avg_duration' => $avgDuration,
            'printed_at' => now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
        ];

        $result = match ($format) {
            'excel', 'xlsx', 'xls' => $exporter->toXlsx($rows, $meta),
            'word', 'docx', 'doc' => $exporter->toDocx($rows, $meta),
            'pdf' => $exporter->toPdf($rows, $meta),
            default => $exporter->toXlsx($rows, $meta),
        };

        $filename = 'rekapan_kunjungan_mangrove_' . $dateFrom . '_sd_' . $dateTo . '.' . $result['ext'];

        return response($result['content'], 200, [
            'Content-Type' => $result['mime'],
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ]);
    }

    /**
     * Ekspor Data Rekapan Kunjungan ke Format CSV
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $this->ensureSessionPurposeColumn();
        $defaultFrom = now()->subDays(29)->format('Y-m-d');
        $defaultTo = now()->format('Y-m-d');
        $carbonStart = $this->parseDateOrDefault($request->query('date_from'), $defaultFrom)->startOfDay();
        $carbonEnd = $this->parseDateOrDefault($request->query('date_to'), $defaultTo)->endOfDay();
        $dateFrom = $carbonStart->format('Y-m-d');
        $dateTo = $carbonEnd->format('Y-m-d');
        $routeId = $request->query('route_id');
        $status = $request->query('status');
        $search = $request->query('search');

        $query = VisitSession::query()
            ->with([
                'user:id,name,origin_city,organization,visit_purpose_id,group_members',
                'user.visitPurpose:id,name',
                'visitPurpose:id,name',
                'route:id,name,code',
                'gate:id,name',
                'sosEvents' => fn($q) => $q->select('id', 'visit_session_id', 'status', 'category'),
            ])
            ->whereBetween('checked_in_at', [$carbonStart, $carbonEnd])
            ->when($routeId, fn($q) => $q->where('route_id', $routeId))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $escaped = addcslashes((string) $search, '%_\\');
                $q->whereHas('user', function ($uq) use ($escaped) {
                    $uq->where('name', 'like', "%{$escaped}%")
                       ->orWhere('origin_city', 'like', "%{$escaped}%")
                       ->orWhere('organization', 'like', "%{$escaped}%");
                });
            })
            ->orderBy('checked_in_at', 'desc');

        $filename = 'rekapan_kunjungan_mangrove_' . $dateFrom . '_sd_' . $dateTo . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            
            // UTF-8 BOM untuk Microsoft Excel agar terbaca rapi
            fputs($handle, "\xEF\xBB\xBF");

            // Header Kolom CSV
            fputcsv($handle, [
                'No',
                'UUID Kunjungan',
                'Tanggal',
                'Waktu Check-In',
                'Waktu Selesai',
                'Durasi (Menit)',
                'Nama Pengunjung/Ketua',
                'Sesi Jalur Ke-',
                'Jumlah Jiwa (Party Size)',
                'Daftar Anggota Regu',
                'Kota Asal',
                'Instansi/Organisasi',
                'Tujuan Kunjungan',
                'Pilihan Rute',
                'Jarak Tempuh (Meter)',
                'Status',
                'Ada Panggilan Darurat SOS',
            ]);

            $no = 1;
            $query->chunk(200, function ($sessions) use ($handle, &$no) {
                foreach ($sessions as $session) {
                    $durationMinutes = '-';
                    if ($session->checked_in_at && $session->ended_at) {
                        $durationMinutes = Carbon::parse($session->checked_in_at)->diffInMinutes(Carbon::parse($session->ended_at));
                    } elseif ($session->checked_in_at && in_array($session->status, ['checked_in', 'in_progress'])) {
                        $durationMinutes = Carbon::parse($session->checked_in_at)->diffInMinutes(now()) . ' (Aktif)';
                    }

                    // Format anggota regu
                    $membersList = '-';
                    $rawMembers = $session->group_members ?? $session->user?->group_members ?? null;
                    if (is_array($rawMembers) && count($rawMembers) > 0) {
                        $membersList = implode('; ', $rawMembers);
                    }

                    $startLocal = $session->checked_in_at ? Carbon::parse($session->checked_in_at)->timezone('Asia/Jakarta') : null;
                    $endLocal = $session->ended_at ? Carbon::parse($session->ended_at)->timezone('Asia/Jakarta') : null;

                    fputcsv($handle, array_map([$this, 'safeCsvCell'], [
                        $no++,
                        $session->uuid,
                        $startLocal ? $startLocal->format('Y-m-d') : '-',
                        $startLocal ? $startLocal->format('H:i:s') . ' WIB' : '-',
                        $endLocal ? $endLocal->format('H:i:s') . ' WIB' : '-',
                        $durationMinutes,
                        $session->user?->name ?? 'Pengunjung',
                        $session->day_route_sequence,
                        $session->party_size ?? 1,
                        $membersList,
                        $session->user?->origin_city ?? '-',
                        $session->user?->organization ?? '-',
                        $session->visitPurpose?->name ?? $session->user?->visitPurpose?->name ?? '-',
                        $session->route?->name ?? 'Belum Pilih Rute',
                        $session->distance_m ?? 0,
                        strtoupper($session->status),
                        $session->sosEvents->count() > 0 ? 'YA (' . $session->sosEvents->count() . ' insiden)' : 'TIDAK',
                    ]));
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
