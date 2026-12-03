<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Loan;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'loan_id' => Loan::factory(),
            'date' => fake()->dateTimeBetween('-1 year', 'now'),
            'or_no' => 'OR-' . fake()->unique()->numerify('#####'),
            'payee' => fake()->name(),
            'amount' => fake()->numberBetween(500, 5000),
        ];
    }
}
