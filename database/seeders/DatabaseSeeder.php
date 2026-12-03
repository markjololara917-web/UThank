<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Debtor;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Debtor::factory(50)->create()->each(function ($debtor) {

            $debtor->loans()->createMany(
                \App\Models\Loan::factory(2)->make([
                    'debtor_id' => $debtor->id
                ])->toArray()
            );

            $debtor->loans()->get()->each(function ($loan) use ($debtor) {

                $loan->payments()->createMany(
                    \App\Models\Payment::factory(3)->make([
                        'loan_id' => $loan->id,
                        'payee' => $debtor->name
                    ])->toArray()
                );

            });

        });
    }
}
