<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !$user->role || $user->status === 'suspended') {
            if ($request->expectsJson() || $request->is('api/*') || $request->is('admin/live/*') || $request->is('admin/api/*')) {
                return response()->json([
                    'success' => false,
                    'error' => [
                        'code' => 'FORBIDDEN',
                        'message' => 'Akses ditolak. Akun tidak aktif atau bukan staf.',
                    ],
                ], 403);
            }
            abort(403, 'Akses ditolak. Akun Anda tidak memiliki hak akses staf yang aktif.');
        }

        if (!in_array($user->role->code, $roles, true)) {
            if ($request->expectsJson() || $request->is('api/*') || $request->is('admin/live/*') || $request->is('admin/api/*')) {
                return response()->json([
                    'success' => false,
                    'error' => [
                        'code' => 'FORBIDDEN',
                        'message' => 'Akses ditolak. Role Anda tidak diizinkan.',
                    ],
                ], 403);
            }
            abort(403, 'Akses ditolak. Role Anda tidak memiliki izin membuka halaman ini.');
        }

        return $next($request);
    }
}