<?php

namespace Database\Seeders;

use App\Models\TermsOfPayments;
use Illuminate\Database\Seeder;

class TermsOfPaymentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TermsOfPayments::Create(['name' => 'Advance']);
        TermsOfPayments::Create(['name' => 'After PI']);
        TermsOfPayments::Create(['name' => 'Before Dispatch']);

    }
}
