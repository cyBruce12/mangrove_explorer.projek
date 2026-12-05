<?php

namespace Database\Seeders;

use App\Models\VisitPurpose;
use Illuminate\Database\Seeder;

class VisitPurposeSeeder extends Seeder
{
    public function run(): void
    {
        $purposes = [
            ['code' => 'liburan', 'name' => 'Liburan / Rekreasi', 'route_category' => 'edukasi', 'sort_order' => 1],
            ['code' => 'edukasi', 'name' => 'Edukasi Sekolah/Kampus', 'route_category' => 'edukasi', 'sort_order' => 2],
            ['code' => 'riset', 'name' => 'Penelitian / Riset', 'route_category' => 'riset', 'sort_order' => 3],
            ['code' => 'konservasi', 'name' => 'Konservasi / Ekologi', 'route_category' => 'ekologi', 'sort_order' => 4],
        ];

        foreach ($purposes as $p) {
            VisitPurpose::updateOrCreate(['code' => $p['code']], $p);
        }
    }
}