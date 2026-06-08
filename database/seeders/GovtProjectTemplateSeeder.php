<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GovtProjectTemplateSeeder extends Seeder
{
    public function run(): void
    {
        // Each template marks "BOM Creation" as the BOM task and
        // "Material Dispatch" as the Dispatch task (exactly one of each).
        $templates = [
            [
                'name'        => 'Govt Solar Pump Scheme',
                'description' => 'Standard government solar water-pump site flow: survey → sanction → procurement → installation → commissioning.',
                'phases'      => [
                    'Survey'        => ['Site Identification', 'Field Survey', 'Feasibility Report'],
                    'Sanction'      => ['Estimate Preparation', 'BOM Creation', 'Administrative Sanction', 'Work Order Issued'],
                    'Procurement'   => ['Material Dispatch', 'Material Receipt at Site'],
                    'Installation'  => ['Civil Work', 'Equipment Installation', 'Wiring & Cabling'],
                    'Commissioning' => ['Testing', 'Inspection', 'Commissioning Certificate', 'Handover'],
                ],
            ],
            [
                'name'        => 'Govt Solar Street Light Scheme',
                'description' => 'Lightweight government street-light site flow.',
                'phases'      => [
                    'Survey'        => ['Site Identification', 'Field Survey'],
                    'Sanction'      => ['Estimate Preparation', 'BOM Creation', 'Administrative Sanction'],
                    'Procurement'   => ['Material Dispatch', 'Material Receipt at Site'],
                    'Installation'  => ['Civil Work', 'Equipment Installation'],
                    'Commissioning' => ['Testing', 'Handover'],
                ],
            ],
        ];

        $phaseMasterIds = DB::table('govt_phase_masters')->pluck('id', 'name');
        $taskMasters    = DB::table('govt_task_masters')->get(['id', 'name', 'govt_phase_master_id']);

        foreach ($templates as $template) {
            $existingId = DB::table('govt_project_templates')->where('name', $template['name'])->value('id');

            if ($existingId) {
                DB::table('govt_template_tasks')
                    ->whereIn('govt_template_phase_id', function ($q) use ($existingId) {
                        $q->select('id')->from('govt_template_phases')->where('govt_project_template_id', $existingId);
                    })->delete();
                DB::table('govt_template_phases')->where('govt_project_template_id', $existingId)->delete();
                DB::table('govt_project_templates')->where('id', $existingId)
                    ->update(['description' => $template['description'], 'status' => 'Active', 'updated_at' => now()]);
                $templateId = $existingId;
            } else {
                $templateId = DB::table('govt_project_templates')->insertGetId([
                    'name' => $template['name'], 'description' => $template['description'], 'status' => 'Active',
                    'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            $phaseSort = 0;
            foreach ($template['phases'] as $phaseName => $taskNames) {
                $phaseMasterId = $phaseMasterIds[$phaseName] ?? null;
                if (!$phaseMasterId) continue;

                $phaseId = DB::table('govt_template_phases')->insertGetId([
                    'govt_project_template_id' => $templateId,
                    'govt_phase_master_id'     => $phaseMasterId,
                    'sort_order'               => $phaseSort++,
                    'created_at' => now(), 'updated_at' => now(),
                ]);

                $taskSort = 0;
                foreach ($taskNames as $taskName) {
                    $taskMaster = $taskMasters->first(fn ($t) => $t->govt_phase_master_id == $phaseMasterId && $t->name === $taskName);
                    if (!$taskMaster) continue;

                    DB::table('govt_template_tasks')->insert([
                        'govt_template_phase_id' => $phaseId,
                        'govt_task_master_id'    => $taskMaster->id,
                        'is_bom'                 => $taskName === 'BOM Creation',
                        'is_dispatch'            => $taskName === 'Material Dispatch',
                        'sort_order'             => $taskSort++,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
        }

        $this->command?->info('Government Project Templates seeded successfully!');
    }
}
