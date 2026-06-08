<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProjectType;

class ProjectTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projectTypes = [
            [
                'name' => 'Government',
                'remark' => 'government projects',
            ],
            [
                'name' => 'Retail',
                'remark' => 'Individual projects',
            ],
            [
                'name' => 'Commercial',
                'remark' => 'shops',
            ],
        ];

        foreach ($projectTypes as $type) {
            ProjectType::updateOrCreate(
                ['name' => $type['name']],
                ['remark' => $type['remark']]
            );
        }
    }
}
