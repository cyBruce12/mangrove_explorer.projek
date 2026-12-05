<?php

namespace App\Policies;

use App\Models\SosEvent;
use App\Models\User;

class SosEventPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role->code, ['ranger', 'admin', 'super_admin']);
    }

    public function view(User $user, SosEvent $sos): bool
    {
        // Pengunjung hanya bisa lihat SOS-nya sendiri
        if ($sos->visitSession->user_id === $user->id) {
            return true;
        }
        // Ranger/Admin bisa lihat semua
        return in_array($user->role->code, ['ranger', 'admin', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return $user->role->code === 'visitor';
    }

    public function cancel(User $user, SosEvent $sos): bool
    {
        return $sos->visitSession->user_id === $user->id && $sos->status === 'open';
    }

    public function update(User $user, SosEvent $sos): bool
    {
        // Hanya Ranger/Admin yang bisa ubah status (dispatch, resolve)
        return in_array($user->role->code, ['ranger', 'admin', 'super_admin']);
    }
}