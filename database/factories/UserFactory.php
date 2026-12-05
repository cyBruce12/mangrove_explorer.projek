<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uuid' => fake()->uuid(),
            'role_id' => Role::where('code', 'visitor')->first()?->id ?? 1,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'origin_city' => fake()->city(),
            'organization' => 'Pribadi',
            'status' => 'active',
            'password' => Hash::make('password'),
        ];
    }
}