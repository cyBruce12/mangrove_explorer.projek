<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureConsentGranted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Cek apakah user memiliki consent 'location' yang granted
        $hasLocationConsent = $user->consents()
            ->where('type', 'location')
            ->where('granted', true)
            ->exists();

        if (! $hasLocationConsent) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'CONSENT_REQUIRED',
                    'message' => 'Anda harus memberikan persetujuan lokasi (consent) terlebih dahulu.',
                ],
            ], 403);
        }

        return $next($request);
    }
}