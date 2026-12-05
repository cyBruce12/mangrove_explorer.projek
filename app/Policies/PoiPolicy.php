<?php

namespace App\Policies;

use App\Models\Poi;
use App\Models\User;

class PoiPolicy
{
    public function viewAny(?User $user): bool
    {
        return true; // Guest boleh lihat daftar POI published
    }

    public function view(?User $user, Poi $poi): bool
    {
        if ($poi->status === 'published') {
            return true;
        }
        return $user && in_array($user->role->code, ['admin', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role->code, ['admin', 'super_admin']);
    }

    public function update(User $user, Poi $poi): bool
    {
        return in_array($user->role->code, ['admin', 'super_admin']);
    }

    public function delete(User $user, Poi $poi): bool
    {
        return $user->role->code === 'super_admin';
    }
}