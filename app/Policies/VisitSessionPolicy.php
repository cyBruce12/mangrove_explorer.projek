<?php

namespace App\Policies;

use App\Models\VisitSession;
use App\Models\User;

class VisitSessionPolicy
{
    /**
     * Tentukan apakah user bisa melihat daftar kunjungan.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role->code, ['ranger', 'admin', 'super_admin', 'researcher']);
    }

    /**
     * Tentukan apakah user bisa melihat detail kunjungan.
     * Pengunjung hanya bisa melihat miliknya sendiri.
     */
    public function view(User $user, VisitSession $visit): bool
    {
        // Pengunjung hanya bisa melihat miliknya
        if ($user->id === $visit->user_id) {
            return true;
        }

        // Ranger/Admin bisa melihat semua
        return in_array($user->role->code, ['ranger', 'admin', 'super_admin', 'researcher']);
    }

    /**
     * Tentukan apakah user bisa memulai rute.
     */
    public function start(User $user, VisitSession $visit): bool
    {
        return $user->id === $visit->user_id && $visit->status === 'checked_in';
    }

    /**
     * Tentukan apakah user bisa checkout.
     */
    public function checkout(User $user, VisitSession $visit): bool
    {
        return $user->id === $visit->user_id && $visit->status === 'in_progress';
    }

    /**
     * Tentukan apakah user bisa memodifikasi sesi.
     */
    public function update(User $user, VisitSession $visit): bool
    {
        if ($user->id === $visit->user_id) {
            return true;
        }
        return in_array($user->role->code, ['admin', 'super_admin']);
    }
}