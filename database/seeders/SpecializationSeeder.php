<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SpecializationSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key constraints to allow truncating
        Schema::disableForeignKeyConstraints();
        DB::table('specializations')->truncate();
        Schema::enableForeignKeyConstraints();

        $specializations = [

            ['name' => 'Ssy', 'remark' => ''],
            ['name' => 'spp', 'remark' => ''],

            ['name' => 'Jjm', 'remark' => ''],
            ['name' => 'dual pump', 'remark' => ''],
            ['name' => 'Ongrid', 'remark' => ''],
            ['name' => 'Fabrication & Structural Works', 'remark' => ''],
            ['name' => 'biogas', 'remark' => ''],
            ['name' => 'maintenance', 'remark' => '']
        ];

        foreach ($specializations as $spec) {
            DB::table('specializations')->insert([
                'name' => $spec['name'],
                'remark' => $spec['remark'],
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
