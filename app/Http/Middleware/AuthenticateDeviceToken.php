<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateDeviceToken
{
    public function handle(Request $request, Closure $next): Response
    {
        // Sanctum menangani validasi Bearer Token secara otomatis via middleware 'auth:sanctum'
        // Middleware ini bisa digunakan untuk validasi tambahan jika diperlukan.
        if (! $request->user()) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'UNAUTHENTICATED',
                    'message' => 'Token perangkat tidak valid atau sudah kedaluwarsa.',
                ],
            ], 401);
        }

        return $next($request);
    }
}