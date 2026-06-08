<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['name' => 'Nos', 'code' => 'NOS', 'type' => 'Count'],
            ['name' => 'Set', 'code' => 'SET', 'type' => 'Count'],
            ['name' => 'Meter', 'code' => 'MTR', 'type' => 'Length'],
            ['name' => 'Bag', 'code' => 'BAG', 'type' => 'Weight'],
            ['name' => 'Packet', 'code' => 'PKT', 'type' => 'Count'],
        ];

        foreach ($units as $u) {
            Unit::updateOrCreate(
                ['code' => $u['code']],
                [
                    'name' => $u['name'],
                    'type' => $u['type'],
                    'is_allowed' => 1,
                    'created_by' => 1
                ]
            );
        }
    }
}
