<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KitMaster;
use App\Models\Unit;

class KitMasterSeeder extends Seeder
{
    public function run(): void
    {
        $unitId = Unit::where('code', 'NOS')->value('id');

        $purchasePrice = rand(50000, 150000);
        $sellingPrice = round($purchasePrice * 1.2, 2); // 20% margin
        $kitPrice = round($sellingPrice * 0.95, 2); // 5% discount for kit

        KitMaster::updateOrCreate(
            ['kit_name' => '5KW Solar Kit'],
            [
                'capacity' => '5KW',
                'description' => 'Complete solar kit package for 5KW installation',
                'hsn_code' => 'KIT001',
                'purchase_price' => $purchasePrice,
                'selling_price' => $sellingPrice,
                'kit_price' => $kitPrice,
                'qty' => 1,
                'unit_id' => $unitId,
                'remark' => 'Auto seeded kit based on Image 1 data',
            ]
        );
    }
}
