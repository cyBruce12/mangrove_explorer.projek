<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Hanya cek jika user adalah admin atau super_admin
        if ($user && in_array($user->role->code, ['admin', 'super_admin'])) {
            if (is_null($user->two_factor_confirmed_at)) {
                return response()->json([
                    'success' => false,
                    'error' => [
                        'code' => 'TWO_FACTOR_REQUIRED',
                        'message' => 'Anda wajib mengaktifkan 2FA sebelum mengakses halaman ini.',
                    ],
                ], 403);
            }
        }

        return $next($request);
    }
}