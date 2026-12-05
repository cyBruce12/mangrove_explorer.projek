<?php

namespace App\Modules\Visit\Services;

use App\Models\SosEvent;
use App\Models\VisitSession;
use App\Models\Alert;
use App\Events\SosTriggered;
use Illuminate\Support\Facades\DB;
use MatanYadaev\EloquentSpatial\Objects\Point;

class SosService
{
    public function trigger(array $data, ?int $userId = null): SosEvent
    {
        return DB::transaction(function () use ($data, $userId) {
            // 1. Ambil data kunjungan milik user terautentikasi
            $query = VisitSession::with('user')->where('uuid', $data['visit_uid']);
            if ($userId !== null) {
                $query->where('user_id', $userId);
            }
            $visit = $query->firstOrFail();
            
            // 2. Cek deduplikasi
            $existing = SosEvent::where('client_uuid', $data['client_uuid'])->first();
            if ($existing) {
                return $existing;
            }

            // 3. Buat Event SOS
            $sos = SosEvent::create([
                'visit_session_id' => $visit->id,
                'client_uuid' => $data['client_uuid'],
                'location' => new Point($data['location']['lat'], $data['location']['lng'], 4326),
                'accuracy_m' => $data['location']['accuracy_m'] ?? null,
                'category' => $data['category'] ?? 'other',
                'message' => $data['message'] ?? null,
                'status' => 'open',
                'triggered_at' => now(),
                'received_at' => now(),
            ]);

            // 4. Buat Alert Critical (Sekarang $visit->user->name aman karena sudah di-load)
            $alert = Alert::create([
                'visit_session_id' => $visit->id,
                'type' => 'sos',
                'severity' => 'critical',
                'status' => 'open',
                'title' => 'SOS DITERIMA!',
                'message' => "Pengunjung {$visit->user->name} membutuhkan bantuan darurat.",
            ]);

            $sos->update(['alert_id' => $alert->id]);

            // 5. Load relasi visitSession agar Event SosTriggered tidak error
            $sos->load('visitSession.user');

            // 6. Trigger Event
            SosTriggered::dispatch($sos);

            return $sos;
        });
    }
}