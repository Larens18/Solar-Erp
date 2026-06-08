<?php

namespace Database\Seeders;

use App\Models\RetailContact;
use App\Models\RetailEngagement;
use App\Models\RetailProject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RetailEngagementSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'contact_phone'        => '9810012345',
                'template_name'        => 'Solar Rooftop Installation - Residential',
                'name_suffix'          => '5 kW Rooftop',
                'estimated_start_date' => '2026-05-15',
                'estimated_end_date'   => '2026-06-10',
                'actual_start_date'    => '2026-05-18',
                'actual_end_date'      => null,
                'status'               => 'In Progress',
                'notes'                => 'On-site survey done; awaiting structure delivery.',
            ],
            [
                'contact_phone'        => '9876512340',
                'template_name'        => 'Solar Rooftop Installation - Commercial',
                'name_suffix'          => '50 kW Commercial Rooftop',
                'estimated_start_date' => '2026-06-01',
                'estimated_end_date'   => '2026-08-30',
                'actual_start_date'    => null,
                'actual_end_date'      => null,
                'status'               => 'Confirmed',
                'notes'                => 'PO received; kickoff scheduled.',
            ],
            [
                'contact_phone'        => '9988776655',
                'template_name'        => 'Solar Pump Installation Project',
                'name_suffix'          => '7.5 HP Solar Pump',
                'estimated_start_date' => '2026-04-20',
                'estimated_end_date'   => '2026-05-05',
                'actual_start_date'    => '2026-04-22',
                'actual_end_date'      => '2026-05-02',
                'status'               => 'Completed',
                'notes'                => 'Handover done. Customer satisfied.',
            ],
        ];

        foreach ($samples as $s) {
            $contact = RetailContact::where('phone', $s['contact_phone'])->first();
            if (!$contact) {
                $this->command->warn("Skipping engagement: contact {$s['contact_phone']} not found.");
                continue;
            }

            $template = RetailProject::with(['phases.phaseMaster', 'phases.tasks.taskMaster'])
                ->where('name', $s['template_name'])->first();
            if (!$template) {
                $this->command->warn("Skipping engagement: template {$s['template_name']} not found.");
                continue;
            }

            $name = trim($contact->first_name . ' ' . $contact->last_name) . ' — ' . $s['name_suffix'];

            DB::transaction(function () use ($s, $contact, $template, $name) {
                /** @var RetailEngagement|null $engagement */
                $engagement = RetailEngagement::where('name', $name)->first();

                if ($engagement) {
                    // Wipe existing phases/tasks (cascade removes form
                    // submissions / chat messages / history rows) so the
                    // engagement re-syncs to the current template.
                    $phaseIds = $engagement->phases()->pluck('id');
                    if ($phaseIds->isNotEmpty()) {
                        DB::table('retail_engagement_tasks')->whereIn('retail_engagement_phase_id', $phaseIds)->delete();
                    }
                    $engagement->phases()->delete();

                    $engagement->update([
                        'retail_contact_id'    => $contact->id,
                        'retail_project_id'    => $template->id,
                        'description'          => $template->description,
                        'estimated_start_date' => $s['estimated_start_date'],
                        'estimated_end_date'   => $s['estimated_end_date'],
                        'actual_start_date'    => $s['actual_start_date'],
                        'actual_end_date'      => $s['actual_end_date'],
                        'status'               => $s['status'],
                        'notes'                => $s['notes'],
                    ]);
                } else {
                    $engagement = RetailEngagement::create([
                        'retail_contact_id'    => $contact->id,
                        'retail_project_id'    => $template->id,
                        'name'                 => $name,
                        'description'          => $template->description,
                        'estimated_start_date' => $s['estimated_start_date'],
                        'estimated_end_date'   => $s['estimated_end_date'],
                        'actual_start_date'    => $s['actual_start_date'],
                        'actual_end_date'      => $s['actual_end_date'],
                        'status'               => $s['status'],
                        'notes'                => $s['notes'],
                        'created_by'           => 1,
                    ]);
                }

                foreach ($template->phases as $tplPhase) {
                    $phase = $engagement->phases()->create([
                        'retail_phase_master_id' => $tplPhase->retail_phase_master_id,
                        'sort_order'             => $tplPhase->sort_order,
                        'status'                 => 'Pending',
                    ]);
                    foreach ($tplPhase->tasks as $tplTask) {
                        $phase->tasks()->create([
                            'retail_task_master_id' => $tplTask->retail_task_master_id,
                            'is_bom'                => (bool) $tplTask->is_bom,
                            'is_dispatch'           => (bool) $tplTask->is_dispatch,
                            'sort_order'            => $tplTask->sort_order,
                            'status'                => 'Pending',
                        ]);
                    }
                }
            });
        }

        $this->command->info('Retail Engagements seeded successfully!');
    }
}
