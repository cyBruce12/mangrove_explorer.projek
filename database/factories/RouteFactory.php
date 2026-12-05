<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RouteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'R-' . strtoupper(fake()->unique()->lexify('????')),
            'name' => fake()->sentence(3),
            'category' => 'edukasi',
            'difficulty' => 'easy',
            'distance_m' => fake()->numberBetween(200, 1500),
            'est_minutes' => fake()->numberBetween(20, 60),
            'status' => 'published',
            'version' => 1,
        ];
    }
}