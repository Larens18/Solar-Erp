<?php

namespace Database\Seeders;

use App\Models\ProjectType;
use App\Models\SchemeMaster;
use Illuminate\Database\Seeder;

class SchemeMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $govtType = ProjectType::where('name', 'Government')->first();
        $retailType = ProjectType::where('name', 'Retail')->first();
        $commercialType = ProjectType::where('name', 'Commercial')->first();

        $schemes = [
            [
                'scheme_name' => 'PM Surya Ghar',
                'scheme_code' => 'PSGY',
                'project_type_id' => $govtType ? $govtType->id : null,
                'project_type' => $govtType ? $govtType->name : 'GOVT',
                'remark' => 'Solar power scheme for households',
                'created_by' => 1,
                'status' => 1,
            ],
            [
                'scheme_name' => 'Jal Jeevan Mission',
                'scheme_code' => 'JJM',
                'project_type_id' => $govtType ? $govtType->id : null,
                'project_type' => $govtType ? $govtType->name : 'GOVT',
                'remark' => 'Water supply mission',
                'created_by' => 1,
                'status' => 1,
            ],
            [
                'scheme_name' => 'Saubhagya Yojana',
                'scheme_code' => 'SSY',
                'project_type_id' => $govtType ? $govtType->id : null,
                'project_type' => $govtType ? $govtType->name : 'GOVT',
                'remark' => 'Electricity for all scheme',
                'created_by' => 1,
                'status' => 1, 
            ],
            [
                'scheme_name' => 'Other Retail',
                'scheme_code' => 'OTHER',
                'project_type_id' => $retailType ? $retailType->id : null,
                'project_type' => $retailType ? $retailType->name : null,
                'remark' => 'Standard retail service scheme',
                'created_by' => 1,
                'status' => 1,
            ],
            [
                'scheme_name' => 'Other Commercial',
                'scheme_code' => 'OTHER',
                'project_type_id' => $commercialType ? $commercialType->id : null,
                'project_type' => $commercialType ? $commercialType->name : null,
                'remark' => 'Other projects',
                'created_by' => 1,
                'status' => 1,
            ],
        ];

        foreach ($schemes as $scheme) {
            SchemeMaster::updateOrCreate(
                [
                    'scheme_code' => $scheme['scheme_code'],
                    'project_type_id' => $scheme['project_type_id']
                ],
                $scheme
            );
        }
    }
}
