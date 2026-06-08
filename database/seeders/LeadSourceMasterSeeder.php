<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeadSourceMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::first();
        $createdById = $user ? $user->id : null;

        $sources = [
            ['source_name' => 'App', 'remark' => 'Application lead source'],
            ['source_name' => 'WA', 'remark' => 'WhatsApp lead source'],
            ['source_name' => 'Phone', 'remark' => 'Phone call lead source'],
            ['source_name' => 'Mail', 'remark' => 'Email inquiry lead source'],
            ['source_name' => 'Call', 'remark' => 'Direct call lead source'],
            ['source_name' => 'Walk-in', 'remark' => 'Walk-in lead source'],
        ];

        foreach ($sources as $source) {
            \App\Models\NewLeadSourceMaster::firstOrCreate(
                ['source_name' => $source['source_name']],
                [
                    'remark' => $source['remark'],
                    'status' => 'Active',
                    'created_by' => $createdById
                ]
            );
        }
    }
}
