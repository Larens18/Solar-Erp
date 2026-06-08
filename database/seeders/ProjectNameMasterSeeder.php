<?php

namespace Database\Seeders;

use App\Models\ProjectNameMaster;
use App\Models\SchemeMaster;
use Illuminate\Database\Seeder;

class ProjectNameMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $schemes = SchemeMaster::all();
        if ($schemes->isEmpty()) {
            $this->command->info('No Schemes found. Please run SchemeMasterSeeder first.');
            return;
        }

        $solarProjects = [
            "Solar Rooftop Installation - Residential",
            "Solar Rooftop Installation - Commercial",
            "Solar Pump Installation Project",
            "Ground Mounted Solar Power Plant",
            "Solar Street Light Installation",
            "Solar Water Heater Project",
            "Off-Grid Solar System Setup",
            "On-Grid Solar System Setup",
            "Solar Mini Grid Project",
            "Industrial Solar Power Plant"
        ];

        foreach ($solarProjects as $index => $project) {
            $scheme = $schemes->random();

            ProjectNameMaster::firstOrCreate(
                ['name' => $project],
                [
                    'project_name_code' => "SOL-" . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                    'scheme_id'         => $scheme->id,
                    'scheme_name'       => $scheme->scheme_name,
                    'project_type_id'   => $scheme->project_type_id,
                    'project_type'      => $scheme->project_type,
                    'remark'            => "Solar Project - " . $project,
                    'created_by'        => 1,
                ]
            );
        }

        $this->command->info('Project Name Master seeded successfully!');
    }
}
