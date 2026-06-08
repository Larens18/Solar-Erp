<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GovtTaskMasterSeeder extends Seeder
{
    public function run(): void
    {
        // Sort_order = position within phase. Each project template marks
        // "BOM Creation" as the BOM task and "Material Dispatch" as the
        // Dispatch task (exactly one of each).
        $tasksByPhase = [
            'Survey' => [
                'Site Identification',
                'Field Survey',
                'Feasibility Report',
            ],
            'Sanction' => [
                'Estimate Preparation',
                'BOM Creation',
                'Administrative Sanction',
                'Work Order Issued',
            ],
            'Procurement' => [
                'Material Dispatch',
                'Material Receipt at Site',
            ],
            'Installation' => [
                'Civil Work',
                'Equipment Installation',
                'Wiring & Cabling',
            ],
            'Commissioning' => [
                'Testing',
                'Inspection',
                'Commissioning Certificate',
                'Handover',
            ],
        ];

        foreach ($tasksByPhase as $phaseName => $taskNames) {
            $phaseId = DB::table('govt_phase_masters')->where('name', $phaseName)->value('id');
            if (!$phaseId) continue;

            foreach ($taskNames as $index => $taskName) {
                DB::table('govt_task_masters')->updateOrInsert(
                    ['govt_phase_master_id' => $phaseId, 'name' => $taskName],
                    ['status' => 'Active', 'sort_order' => $index + 1, 'updated_at' => now(), 'created_at' => now()]
                );
            }
        }
    }
}
