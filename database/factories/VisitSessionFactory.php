<?php

namespace Database\Factories;

use App\Models\Gate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class VisitSessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uuid' => fake()->uuid(),
            'user_id' => User::factory(),
            'gate_id' => Gate::first()?->id ?? 1,
            'status' => 'checked_in',
            'party_size' => 1,
            'checked_in_at' => now(),
        ];
    }
}