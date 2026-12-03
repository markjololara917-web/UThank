<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DebtorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'address' => fake()->address(),
            'phone' => fake()->numerify('09#########'),
            'credit_limit' => fake()->numberBetween(10000, 100000),
        ];
    }
}
