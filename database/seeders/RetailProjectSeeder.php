<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RetailProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Each template lists tasks in execution order. Sort_order inside the
        // phase is taken from this array's index. BOM Creation → Token Amount
        // Collection → Dispatch invariant is preserved across every template.
        $templates = [
            [
                'name'        => 'Solar Rooftop Installation - Residential',
                'description' => 'Standard template for residential rooftop solar PV system installation, from lead capture to post-installation support.',
                'phases'      => [
                    'Initiation' => [
                        'Lead Capture', 'Initial Customer Call', 'Site Survey', 'Requirement Analysis',
                    ],
                    'Approval' => [
                        'Cost Estimation', 'BOM Creation', 'Quotation Sent', 'Customer Approval',
                        'Token Amount Collection', 'Work Order', 'Net Metering Application',
                    ],
                    'Execution' => [
                        'Procurement', 'Dispatch', 'Material Receipt at Site', 'Civil & Structural Work',
                        'Panel Installation', 'Wiring & Commissioning', 'Earthing & Lightning Protection', 'Testing',
                    ],
                    'Validation' => [
                        'Internal QC', 'DISCOM Inspection', 'Customer Sign-off',
                    ],
                    'Termination' => [
                        'Final Inspection', 'Final Payment Collection', 'Handover', 'Post-Installation Support',
                    ],
                ],
            ],
            [
                'name'        => 'Solar Rooftop Installation - Commercial',
                'description' => 'End-to-end project flow for commercial rooftop solar setups including DISCOM approvals, net metering and large-scale commissioning.',
                'phases'      => [
                    'Initiation' => [
                        'Lead Capture', 'Initial Customer Call', 'Site Survey', 'Requirement Analysis',
                    ],
                    'Approval' => [
                        'Cost Estimation', 'BOM Creation', 'Quotation Sent', 'Customer Approval',
                        'Token Amount Collection', 'Work Order', 'Net Metering Application',
                    ],
                    'Execution' => [
                        'Procurement', 'Dispatch', 'Material Receipt at Site', 'Civil & Structural Work',
                        'Panel Installation', 'Wiring & Commissioning', 'Earthing & Lightning Protection', 'Testing',
                    ],
                    'Validation' => [
                        'Internal QC', 'DISCOM Inspection', 'Customer Sign-off',
                    ],
                    'Termination' => [
                        'Final Inspection', 'Final Payment Collection', 'Handover', 'Post-Installation Support',
                    ],
                ],
            ],
            [
                'name'        => 'Solar Pump Installation Project',
                'description' => 'Template for agricultural / residential solar water pump installations (off-grid — no net metering, no DISCOM inspection).',
                'phases'      => [
                    'Initiation' => [
                        'Lead Capture', 'Initial Customer Call', 'Site Survey', 'Requirement Analysis',
                    ],
                    'Approval' => [
                        'Cost Estimation', 'BOM Creation', 'Quotation Sent', 'Customer Approval',
                        'Token Amount Collection', 'Work Order',
                    ],
                    'Execution' => [
                        'Procurement', 'Dispatch', 'Material Receipt at Site', 'Civil & Structural Work',
                        'Panel Installation', 'Wiring & Commissioning', 'Earthing & Lightning Protection', 'Testing',
                    ],
                    'Validation' => [
                        'Internal QC', 'Customer Sign-off',
                    ],
                    'Termination' => [
                        'Final Inspection', 'Final Payment Collection', 'Handover',
                    ],
                ],
            ],
            [
                'name'        => 'Solar Street Light Installation',
                'description' => 'Lightweight template for solar street light projects — pole installation, wiring and final testing only.',
                'phases'      => [
                    'Initiation' => [
                        'Lead Capture', 'Site Survey',
                    ],
                    'Approval' => [
                        'Cost Estimation', 'BOM Creation', 'Customer Approval', 'Token Amount Collection', 'Work Order',
                    ],
                    'Execution' => [
                        'Procurement', 'Dispatch', 'Civil & Structural Work', 'Panel Installation',
                        'Wiring & Commissioning', 'Testing',
                    ],
                    'Validation' => [
                        'Internal QC',
                    ],
                    'Termination' => [
                        'Final Inspection', 'Final Payment Collection', 'Handover',
                    ],
                ],
            ],
        ];

        $phaseMasterIds = DB::table('retail_phase_masters')->pluck('id', 'name');
        $taskMasters    = DB::table('retail_task_masters')->get(['id', 'name', 'retail_phase_master_id']);

        foreach ($templates as $template) {
            $existingId = DB::table('retail_projects')->where('name', $template['name'])->value('id');

            if ($existingId) {
                DB::table('retail_tasks')
                    ->whereIn('retail_phase_id', function ($q) use ($existingId) {
                        $q->select('id')->from('retail_phases')->where('retail_project_id', $existingId);
                    })->delete();
                DB::table('retail_phases')->where('retail_project_id', $existingId)->delete();
                DB::table('retail_projects')->where('id', $existingId)->update([
                    'description' => $template['description'],
                    'status'      => 'Active',
                    'updated_at'  => now(),
                ]);
                $projectId = $existingId;
            } else {
                $projectId = DB::table('retail_projects')->insertGetId([
                    'name'        => $template['name'],
                    'description' => $template['description'],
                    'status'      => 'Active',
                    'created_by'  => 1,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }

            $phaseSortOrder = 0;
            foreach ($template['phases'] as $phaseName => $taskNames) {
                $phaseMasterId = $phaseMasterIds[$phaseName] ?? null;
                if (!$phaseMasterId) continue;

                $phaseId = DB::table('retail_phases')->insertGetId([
                    'retail_project_id'      => $projectId,
                    'retail_phase_master_id' => $phaseMasterId,
                    'sort_order'             => $phaseSortOrder++,
                    'created_at'             => now(),
                    'updated_at'             => now(),
                ]);

                $taskSortOrder = 0;
                foreach ($taskNames as $taskName) {
                    $taskMaster = $taskMasters->first(fn($t) =>
                        $t->retail_phase_master_id == $phaseMasterId && $t->name === $taskName
                    );
                    if (!$taskMaster) continue;

                    // "BOM Creation" → fixed BOM-builder task; "Dispatch" →
                    // fixed partial-dispatch task. Every template has exactly
                    // one of each (by name), so the new feature works on
                    // seeded data too.
                    DB::table('retail_tasks')->insert([
                        'retail_phase_id'       => $phaseId,
                        'retail_task_master_id' => $taskMaster->id,
                        'is_bom'                => $taskName === 'BOM Creation',
                        'is_dispatch'           => $taskName === 'Dispatch',
                        'sort_order'            => $taskSortOrder++,
                        'created_at'            => now(),
                        'updated_at'            => now(),
                    ]);
                }
            }
        }

        $this->command->info('Retail Project Templates seeded successfully!');
    }
}
