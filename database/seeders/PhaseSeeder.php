<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhaseSeeder extends Seeder
{
    public function run(): void
    {
        $phases = [
            [
                'name' => 'Initiation',
                'phase_type' => 'Global',
                'is_mandatory' => 'Yes',
                'sequence_order' => 1,
                'description' => 'Project initiation phase'
            ],
            [
                'name' => 'Planning & Procurement',
                'phase_type' => 'Global',
                'is_mandatory' => 'Yes',
                'sequence_order' => 2,
                'description' => 'Planning and procurement phase'
            ],
            [
                'name' => 'Execution',
                'phase_type' => 'Global',
                'is_mandatory' => 'Yes',
                'sequence_order' => 3,
                'description' => 'Execution phase'
            ],
            [
                'name' => 'Validation (JCC/GAI)',
                'phase_type' => 'Global',
                'is_mandatory' => 'Yes',
                'sequence_order' => 4,
                'description' => 'Validation phase'
            ],
            [
                'name' => 'Approvals (DO/RO/ZO/HO)',
                'phase_type' => 'Global',
                'is_mandatory' => 'Yes',
                'sequence_order' => 5,
                'description' => 'Approval process phase'
            ],
            [
                'name' => 'Payment',
                'phase_type' => 'Global',
                'is_mandatory' => 'Yes',
                'sequence_order' => 6,
                'description' => 'Payment phase'
            ],
        ];

        foreach ($phases as $phase) {
            DB::table('phases')->updateOrInsert(
                ['name' => $phase['name']], // duplicate avoid
                [
                    'phase_type' => $phase['phase_type'],
                    'is_mandatory' => $phase['is_mandatory'],
                    'sequence_order' => $phase['sequence_order'],
                    'description' => $phase['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}