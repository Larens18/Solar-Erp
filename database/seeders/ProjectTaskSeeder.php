<?php

namespace Database\Seeders;

use App\Models\Phase;
use App\Models\ProjectNameMaster;
use App\Models\ProjectType;
use App\Models\SchemeMaster;
use App\Models\TaskMaster;
use App\Models\TaskMasterDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectTaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure we have some Schemes, Project Types, and Phases first
        $schemes = SchemeMaster::all();
        if ($schemes->isEmpty()) {
            $this->command->info('No Schemes found. Please run SchemeMasterSeeder first.');
            return;
        }

        $projectTypes = ProjectType::all();
        if ($projectTypes->isEmpty()) {
            $this->command->info('No Project Types found. Please run ProjectTypeSeeder first.');
            return;
        }

        $phases = Phase::all();
        if ($phases->isEmpty()) {
            $this->command->info('No Phases found. Please run PhaseSeeder first.');
            return;
        }

        // 2. Fetch existing projects
        $projectNames = ProjectNameMaster::all();
        if ($projectNames->isEmpty()) {
            $this->command->info('No Projects found. Please run ProjectNameMasterSeeder first.');
            return;
        }

        // 3. Create 10 Task Masters with Details
        for ($i = 1; $i <= 10; $i++) {
            $projectType = $projectTypes->random();
            $projectName = collect($projectNames)->random();
            $phase = $phases->random();

            // Unique check for Task Master (Project Type + Phase)
            $exists = TaskMaster::where('project_type_id', $projectType->id)
                                ->where('phase_id', $phase->id)
                                ->exists();
            
            if (!$exists) {
                $taskMaster = TaskMaster::create([
                    'project_type_id' => $projectType->id,
                    'project_name_id' => $projectName->id,
                    'phase_id'        => $phase->id,
                    'remark'          => "Task Set for " . $projectName->name . " (Phase: " . $phase->name . ")",
                ]);

                // Add 3 dummy tasks per Task Master
                for ($j = 1; $j <= 3; $j++) {
                    TaskMasterDetail::create([
                        'task_master_id' => $taskMaster->id,
                        'task_name'      => "Sub Task " . $j . " - Execution",
                        'description'    => "Step " . $j . " of phase " . $phase->name . " for " . $projectName->name,
                    ]);
                }
            }
        }

        $this->command->info('Solar Projects and Task Masters seeded successfully!');
    }
}
