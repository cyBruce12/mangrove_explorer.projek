<?php

namespace Database\Seeders;

use App\Models\Gate;
use Illuminate\Database\Seeder;
use MatanYadaev\EloquentSpatial\Objects\Point;

class GateSeeder extends Seeder
{
    public function run(): void
    {
        Gate::updateOrCreate(
            ['code' => 'GT-01'],
            [
                'name' => 'Gerbang Utama',
                'description' => 'Pintu masuk utama kawasan mangrove',
                // Koordinat Lng, Lat (Bogor: 106.8, -6.6)
                'location' => new Point(-6.6000, 106.8000, 4326),
                'capacity_per_day' => 500,
                'is_active' => true,
            ]
        );
    }
}