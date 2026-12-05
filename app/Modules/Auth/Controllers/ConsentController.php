<?php

namespace App\Modules\Auth\Controllers;

use App\Models\Consent;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ConsentController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/v1/me/consents
     * Melihat riwayat consent milik pengunjung.
     */
    public function index(Request $request)
    {
        $consents = Consent::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->success($consents);
    }

    /**
     * POST /api/v1/me/consents
     * Mencatat consent baru (lokasi, terms, privacy).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:location,terms,privacy'],
            'version' => ['required', 'string', 'max:20'],
            'granted' => ['required', 'boolean'],
        ]);

        $consent = Consent::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'type' => $validated['type'],
                'version' => $validated['version'],
            ],
            [
                'granted' => $validated['granted'],
                'granted_at' => $validated['granted'] ? now() : null,
                'revoked_at' => !$validated['granted'] ? now() : null,
                'ip_hash' => hash('sha256', $request->ip()),
            ]
        );

        return $this->success($consent, [], 201);
    }
}