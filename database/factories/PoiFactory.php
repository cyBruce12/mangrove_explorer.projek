<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use MatanYadaev\EloquentSpatial\Objects\Point;

class PoiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'POI-' . strtoupper(fake()->unique()->lexify('????')),
            'name' => fake()->sentence(2),
            'location' => new Point(fake()->latitude(-6.7, -6.5), fake()->longitude(106.7, 106.9), 4326),
            'radius_m' => 20,
            'category' => 'edukasi',
            'status' => 'published',
        ];
    }
}