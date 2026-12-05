<?php

namespace Database\Seeders;

use App\Models\Route;
use Illuminate\Database\Seeder;

class RouteSampleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Rute Edukasi (Kartu 1)
        Route::updateOrCreate(
            ['code' => 'R-EDUKASI'],
            [
                'name' => 'Rute Edukasi Singkat',
                'description' => 'Jelajah santai mengenal ekosistem mangrove.',
                'category' => 'edukasi',
                'difficulty' => 'easy',
                'distance_m' => 500,
                'est_minutes' => 40,
                'max_duration_min' => 120,
                'status' => 'published',
                'version' => 1,
            ]
        );

        // 2. Rute Eksplorasi (Kartu 2) - Yang kita punya data petanya
        Route::updateOrCreate(
            ['code' => 'R-EKSPLORASI'],
            [
                'name' => 'Rute Eksplorasi',
                'description' => 'Melewati lebih banyak titik edukasi menarik.',
                // 🛠️ UBAH 'eksplorasi' MENJADI 'edukasi' (karena ENUM menolak 'eksplorasi')
                'category' => 'edukasi', 
                // 🛠️ Pastikan 'medium' valid di ENUM. Jika error, ganti jadi 'moderate' atau 'easy'
                'difficulty' => 'medium', 
                'distance_m' => 1200,
                'est_minutes' => 90,
                'max_duration_min' => 180,
                'status' => 'published',
                'version' => 1,
            ]
        );

        // 3. Rute Riset (Kartu 3)
        Route::updateOrCreate(
            ['code' => 'R-RISET'],
            [
                'name' => 'Rute Riset',
                'description' => 'Jalur terjauh untuk observasi mendalam.',
                'category' => 'riset',
                'difficulty' => 'hard',
                'distance_m' => 2000,
                'est_minutes' => 120,
                'max_duration_min' => 240,
                'status' => 'published',
                'version' => 1,
            ]
        );

        // 4. Spot Pemancingan & Muara (Khusus Pemancing)
        Route::updateOrCreate(
            ['code' => 'R-MANCING'],
            [
                'name' => 'Spot Pemancingan & Muara',
                'description' => 'Akses khusus dermaga muara & gazebo pemancingan dengan durasi santai tanpa batas waktu terburu-buru.',
                'category' => 'ekologi',
                'difficulty' => 'easy',
                'distance_m' => 980,
                'est_minutes' => 360,
                'max_duration_min' => 480,
                'status' => 'published',
                'version' => 1,
            ]
        );
    }
}