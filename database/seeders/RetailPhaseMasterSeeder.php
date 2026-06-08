<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RetailPhaseMasterSeeder extends Seeder
{
    public function run(): void
    {
        $phases = [
            ['name' => 'Initiation',  'sort_order' => 1],
            ['name' => 'Approval',    'sort_order' => 2],
            ['name' => 'Execution',   'sort_order' => 3],
            ['name' => 'Validation',  'sort_order' => 4],
            ['name' => 'Termination', 'sort_order' => 5],
        ];

        foreach ($phases as $phase) {
            DB::table('retail_phase_masters')->updateOrInsert(
                ['name' => $phase['name']],
                [
                    'status' => 'Active',
                    'sort_order' => $phase['sort_order'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
