<?php

namespace App\Modules\Visit\Controllers;

use App\Modules\Visit\Resources\VisitResource;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\VisitSession;
use App\Models\Route as MangroveRoute;
use App\Models\Gate;

class VisitController extends Controller
{
    use ApiResponse;

    public function current(Request $request)
    {
        $visitUid = $request->query('visit_uid');
        $query = VisitSession::where('user_id', $request->user()->id);
        
        if ($visitUid) {
            $session = $query->where('uuid', $visitUid)->first();
        } else {
            $session = $query->whereIn('status', ['checked_in', 'in_progress'])->latest('checked_in_at')->first();
        }

        if (!$session) {
            return $this->error('NOT_FOUND', 'Tidak ada sesi kunjungan aktif.', [], 404);
        }

        return $this->success(new VisitResource($session));
    }

    private function ensurePurposeColumn(): void
    {
        if (Schema::hasTable('visit_sessions') && !Schema::hasColumn('visit_sessions', 'visit_purpose_id')) {
            Schema::table('visit_sessions', function (Blueprint $table) {
                $table->foreignId('visit_purpose_id')->nullable()->after('route_id')->constrained('visit_purposes')->nullOnDelete();
            });
        }
    }

    public function start(Request $request, $uuid)
    {
        $this->ensurePurposeColumn();

        $session = VisitSession::where('uuid', $uuid)
            ->where('user_id', $request->user()->id)
            ->where('status', 'checked_in')
            ->firstOrFail();

        // 🛠️ Validasi route_code & opsional visit_purpose_id per sesi
        $request->validate([
            'route_code' => ['required', 'exists:routes,code'],
            'visit_purpose_id' => ['nullable', 'exists:visit_purposes,id'],
        ]);

        $route = MangroveRoute::where('code', $request->route_code)->firstOrFail();
        $purposeId = $request->input('visit_purpose_id') ?: ($session->visit_purpose_id ?? $request->user()?->visit_purpose_id);

        // 🛠️ Update status menjadi in_progress dan simpan route_id + visit_purpose_id sesi
        $session->update([
            'route_id' => $route->id,
            'visit_purpose_id' => $purposeId,
            'status' => 'in_progress', 
            'started_at' => now(),
            'last_seen_at' => now(),
        ]);

        return $this->success(new VisitResource($session));
    }

    /**
     * Memulai rute berikutnya bagi pengunjung yang telah memiliki Tiket Kunjungan Harian (Daily Pass)
     * Mencatat jam mulai tracking rute baru beserta tujuan kunjungan khusus sesi tersebut.
     */
    public function nextRoute(Request $request)
    {
        $this->ensurePurposeColumn();

        $request->validate([
            'route_code' => ['required', 'exists:routes,code'],
            'visit_purpose_id' => ['nullable', 'exists:visit_purposes,id'],
        ]);

        $user = $request->user();

        // 1. Auto-complete sesi menggantung dari hari sebelumnya jika ada
        VisitSession::where('user_id', $user->id)
            ->whereIn('status', ['checked_in', 'in_progress'])
            ->whereDate('checked_in_at', '<', today())
            ->update([
                'status' => 'completed',
                'ended_at' => now(),
            ]);

        // Pastikan tidak ada sesi yang sedang berlangsung hari ini
        $activeSession = VisitSession::where('user_id', $user->id)
            ->whereIn('status', ['checked_in', 'in_progress'])
            ->whereDate('checked_in_at', today())
            ->first();

        if ($activeSession) {
            return $this->error('CONFLICT', 'Anda masih memiliki sesi jelajah yang aktif hari ini. Selesaikan sesi sebelumnya terlebih dahulu.', [], 409);
        }

        // 2. Ambil referensi sesi hari ini untuk mewarisi gate_id, party_size, dan group_members
        $prevSession = VisitSession::where('user_id', $user->id)
            ->whereDate('checked_in_at', today())
            ->latest('checked_in_at')
            ->first();

        if (!$prevSession) {
            return $this->error('FORBIDDEN', 'Anda belum melakukan scan QR Check-in di gerbang masuk hari ini. Silakan scan QR tiket di loket gerbang terlebih dahulu.', [], 403);
        }

        $gateId = $prevSession->gate_id;
        $partySize = $prevSession->party_size ?? $user->party_size ?? 1;
        $groupMembers = $prevSession->group_members ?? $user->group_members ?? null;

        $route = MangroveRoute::where('code', $request->route_code)->firstOrFail();
        $purposeId = $request->input('visit_purpose_id') ?: ($user?->visit_purpose_id);

        // 3. Buat sesi tracking baru untuk rute kedua/berikutnya dengan tujuan masing-masing sesi
        $session = VisitSession::create([
            'uuid' => (string) Str::uuid(),
            'user_id' => $user->id,
            'gate_id' => $gateId,
            'route_id' => $route->id,
            'visit_purpose_id' => $purposeId,
            'status' => 'in_progress',
            'party_size' => $partySize,
            'group_members' => $groupMembers,
            'checked_in_at' => now(),
            'started_at' => now(),
            'last_seen_at' => now(),
            'device_info' => ['user_agent' => $request->header('User-Agent')],
        ]);

        return $this->success(new VisitResource($session), [], 201);
    }
    
    public function checkout(Request $request, $uuid)
    {
        $session = VisitSession::where('uuid', $uuid)
            ->where('user_id', $request->user()->id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        $session->update(['status' => 'completed', 'ended_at' => now()]);

        return $this->success(new VisitResource($session));
    }
}