<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true),
            'sku' => strtoupper(fake()->bothify('??-####')),
            'brand' => fake()->company(),
            'quantity' => fake()->numberBetween(0, 20),
        ];
    }
}
