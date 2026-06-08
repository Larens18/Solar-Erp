<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GovtPhaseMasterSeeder extends Seeder
{
    public function run(): void
    {
        $phases = [
            ['name' => 'Survey',        'sort_order' => 1],
            ['name' => 'Sanction',      'sort_order' => 2],
            ['name' => 'Procurement',   'sort_order' => 3],
            ['name' => 'Installation',  'sort_order' => 4],
            ['name' => 'Commissioning', 'sort_order' => 5],
        ];

        foreach ($phases as $phase) {
            DB::table('govt_phase_masters')->updateOrInsert(
                ['name' => $phase['name']],
                ['status' => 'Active', 'sort_order' => $phase['sort_order'], 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
