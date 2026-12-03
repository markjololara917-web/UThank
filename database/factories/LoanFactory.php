<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Debtor;

class LoanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'debtor_id' => Debtor::factory(),
            'type' => fake()->randomElement([
                'Personal Loan',
                'Business Loan',
                'Educational Loan',
                'Emergency Loan',
                'Salary Loan'
            ]),
            'terms' => fake()->randomElement([
                '3 Months',
                '6 Months',
                '12 Months',
                '18 Months',
                '24 Months'
            ]),
            'principal' => fake()->numberBetween(5000, 50000),
        ];
    }
}
