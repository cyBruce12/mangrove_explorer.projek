<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['code' => 'visitor', 'name' => 'Pengunjung', 'description' => 'Pengunjung terdaftar via PWA'],
            ['code' => 'ranger', 'name' => 'Ranger', 'description' => 'Petugas lapangan dan pemantau SOS'],
            ['code' => 'researcher', 'name' => 'Peneliti', 'description' => 'Akses data riset dan ekspor'],
            ['code' => 'admin', 'name' => 'Admin', 'description' => 'Mengelola rute, konten, dan pengguna'],
            ['code' => 'super_admin', 'name' => 'Super Admin', 'description' => 'Akses penuh sistem dan pengaturan'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['code' => $role['code']], $role);
        }
    }
}