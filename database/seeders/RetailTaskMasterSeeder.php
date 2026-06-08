<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RetailTaskMasterSeeder extends Seeder
{
    public function run(): void
    {
        // ── FK-preserving renames so existing engagements / templates that
        //    point to the old names keep working but pick up the new label.
        $renames = [
            'Material Dispatch' => 'Dispatch',
            'Payment Closure'   => 'Final Payment Collection',
        ];
        foreach ($renames as $old => $new) {
            DB::table('retail_task_masters')
                ->where('name', $old)
                ->update(['name' => $new]);
        }

        // Canonical task layout. Sort_order = position within phase. The
        // global BOM Creation → Token Amount Collection → Dispatch invariant
        // is enforced by phase ordering (Approval < Execution) + within-phase
        // ordering (BOM before Token).
        $tasksByPhase = [
            'Initiation' => [
                'Lead Capture',
                'Initial Customer Call',
                'Site Survey',
                'Requirement Analysis',
            ],
            'Approval' => [
                'Cost Estimation',
                'BOM Creation',
                'Quotation Sent',
                'Customer Approval',
                'Token Amount Collection',
                'Work Order',
                'Net Metering Application',
            ],
            'Execution' => [
                'Procurement',
                'Dispatch',
                'Material Receipt at Site',
                'Civil & Structural Work',
                'Panel Installation',
                'Wiring & Commissioning',
                'Earthing & Lightning Protection',
                'Testing',
            ],
            'Validation' => [
                'Internal QC',
                'DISCOM Inspection',
                'Customer Sign-off',
            ],
            'Termination' => [
                'Final Inspection',
                'Final Payment Collection',
                'Handover',
                'Post-Installation Support',
            ],
        ];

        foreach ($tasksByPhase as $phaseName => $taskNames) {
            $phaseId = DB::table('retail_phase_masters')->where('name', $phaseName)->value('id');
            if (!$phaseId) continue;

            foreach ($taskNames as $index => $taskName) {
                DB::table('retail_task_masters')->updateOrInsert(
                    [
                        'retail_phase_master_id' => $phaseId,
                        'name'                   => $taskName,
                    ],
                    [
                        'status'     => 'Active',
                        'sort_order' => $index + 1,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }

        // Best-effort cleanup of legacy task masters that are no longer in
        // the canonical list AND not referenced by any template / engagement.
        // FK errors are caught so the seeder stays safe when there *are*
        // leftover references.
        $canonical = collect($tasksByPhase)->flatten()->all();
        $legacy = DB::table('retail_task_masters')
            ->whereNotIn('name', $canonical)
            ->pluck('id', 'name');

        foreach ($legacy as $name => $id) {
            $hasTplRefs = DB::table('retail_tasks')->where('retail_task_master_id', $id)->exists();
            $hasEngRefs = DB::table('retail_engagement_tasks')->where('retail_task_master_id', $id)->exists();
            if ($hasTplRefs || $hasEngRefs) {
                continue;
            }
            try {
                DB::table('retail_task_master_forms')->where('retail_task_master_id', $id)->delete();
                DB::table('retail_task_masters')->where('id', $id)->delete();
            } catch (\Throwable $e) {
                // Leave the orphan in place if something unexpected blocks deletion.
            }
        }
    }
}
