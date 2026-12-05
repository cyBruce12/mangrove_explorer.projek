<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Rute
            ['code' => 'route.create', 'name' => 'Buat Rute', 'group' => 'route'],
            ['code' => 'route.update', 'name' => 'Ubah Rute', 'group' => 'route'],
            ['code' => 'route.publish', 'name' => 'Publish Rute', 'group' => 'route'],
            // SOS & Alert
            ['code' => 'sos.ack', 'name' => 'Terima SOS', 'group' => 'sos'],
            ['code' => 'sos.resolve', 'name' => 'Selesaikan SOS', 'group' => 'sos'],
            // Penelitian
            ['code' => 'research.export', 'name' => 'Ekspor Data Riset', 'group' => 'research'],
            // Pengaturan
            ['code' => 'settings.update', 'name' => 'Ubah Pengaturan', 'group' => 'settings'],
        ];

        foreach ($permissions as $perm) {
            Permission::updateOrCreate(['code' => $perm['code']], $perm);
        }
    }
}