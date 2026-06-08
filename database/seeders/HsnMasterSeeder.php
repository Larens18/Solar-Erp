<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HsnMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('hsn_masters')->insert([

            [
                'id' => 1,
                'hsn_code' => 'HSN001',
                'gst' => 18.00,
                'remark' => null,
                'created_by' => 1,
                'deleted_at' => null,
                'effective_date' => '2026-05-07 09:08:23',
                'created_at' => '2026-05-07 09:08:23',
                'updated_at' => '2026-05-07 09:08:23',
            ],

            [
                'id' => 2,
                'hsn_code' => 'HSN002',
                'gst' => 12.00,
                'remark' => null,
                'created_by' => 1,
                'deleted_at' => null,
                 'effective_date' => '2026-05-07 09:08:23',
                'created_at' => '2026-05-07 09:10:40',
                'updated_at' => '2026-05-07 09:10:40',
            ],

            [
                'id' => 3,
                'hsn_code' => 'HSN003',
                'gst' => 28.00,
                'remark' => null,
                'created_by' => 1,
                'deleted_at' => null,
                 'effective_date' => '2026-05-07 09:08:23',
                'created_at' => '2026-05-07 09:10:54',
                'updated_at' => '2026-05-07 09:10:54',
            ],

            [
                'id' => 4,
                'hsn_code' => 'HSN004',
                'gst' => 5.00,
                'remark' => null,
                'created_by' => 1,
                'deleted_at' => null,
                 'effective_date' => '2026-05-07 09:08:23',
                'created_at' => '2026-05-07 09:11:12',
                'updated_at' => '2026-05-07 09:11:12',
            ],

        ]);
    }
}
