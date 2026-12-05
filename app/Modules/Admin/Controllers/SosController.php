<?php

namespace App\Modules\Admin\Controllers;

use App\Models\SosEvent;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class SosController extends Controller
{
    // 🛠️ Mengambil daftar SOS (dipanggil via JS)
    public function index()
    {
        $sosEvents = SosEvent::orderBy('triggered_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $sosEvents
        ]);
    }

    // 🛠️ Mengubah status SOS (Terima/Selesai)
    public function update(Request $request, $id)
    {
        $sos = SosEvent::findOrFail($id);
        
        $action = $request->input('action');
        $status = match($action) {
            'dispatch', 'dispatched' => 'dispatched',
            'resolve', 'resolved' => 'resolved',
            'false_alarm' => 'false_alarm',
            default => 'open'
        };

        $updateData = ['status' => $status];
        if (in_array($status, ['resolved', 'false_alarm'])) {
            $updateData['resolved_at'] = now();
            if (auth()->check()) {
                $updateData['handled_by'] = auth()->id();
            }
        }

        $sos->update($updateData);

        return response()->json([
            'success' => true,
            'status' => $status,
            'message' => $status === 'dispatched' ? 'Petugas berhasil dikirim ke lokasi.' : 'Status SOS berhasil diperbarui.'
        ]);
    }
}