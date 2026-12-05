<?php

namespace App\Policies;

use App\Models\Route;
use App\Models\User;

class RoutePolicy
{
    public function viewAny(User $user = null): bool
    {
        // Rute bisa dilihat siapa saja (Guest & Visitor)
        return true;
    }

    public function view(?User $user, Route $route): bool
    {
        // Rute published bisa dilihat semua
        if ($route->status === 'published') {
            return true;
        }
        // Rute draft hanya admin
        return $user && in_array($user->role->code, ['admin', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role->code, ['admin', 'super_admin']);
    }

    public function update(User $user, Route $route): bool
    {
        return in_array($user->role->code, ['admin', 'super_admin']);
    }

    public function publish(User $user, Route $route): bool
    {
        return in_array($user->role->code, ['admin', 'super_admin']);
    }

    public function delete(User $user, Route $route): bool
    {
        return $user->role->code === 'super_admin';
    }
}