<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::where('code', 'admin')->first();
        $ranger = Role::where('code', 'ranger')->first();
        $researcher = Role::where('code', 'researcher')->first();
        $superAdmin = Role::where('code', 'super_admin')->first();

        // Super Admin dapat semua
        if ($superAdmin) {
            $superAdmin->permissions()->sync(Permission::all());
        }

        // Admin dapat rute & settings (read/write)
        if ($admin) {
            $adminPerms = Permission::whereIn('group', ['route', 'settings'])->pluck('id');
            $admin->permissions()->sync($adminPerms);
        }

        // Ranger dapat SOS
        if ($ranger) {
            $rangerPerms = Permission::where('group', 'sos')->pluck('id');
            $ranger->permissions()->sync($rangerPerms);
        }

        // Peneliti dapat ekspor riset
        if ($researcher) {
            $researcherPerms = Permission::where('code', 'research.export')->pluck('id');
            $researcher->permissions()->sync($researcherPerms);
        }
    }
}