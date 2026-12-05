<?php

namespace App\Modules\Auth\Repositories;

use App\Models\User;
use Illuminate\Support\Str;

class UserRepository
{
    public function createVisitor(array $data, int $roleId): User
    {
        return User::create([
            'uuid' => (string) Str::uuid(),
            'role_id' => $roleId,
            'visit_purpose_id' => $data['visit_purpose_id'],
            'name' => $data['name'],
            'origin_city' => $data['origin_city'],
            'organization' => $data['organization'],
            'group_members' => $data['group_members'] ?? null,
            'status' => 'active',
            'registered_ip_hash' => hash('sha256', request()->ip()),
        ]);
    }
}