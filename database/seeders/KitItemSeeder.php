<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KitMaster;
use App\Models\ItemMaster;
use App\Models\Brand;
use Illuminate\Support\Facades\DB;

class KitItemSeeder extends Seeder
{
    public function run(): void
    {
        $kit = KitMaster::where('kit_name', '5KW Solar Kit')->first();

        if (!$kit) return;

        // Clear existing items for this kit to avoid duplicates
        DB::table('kit_items')->where('kit_id', $kit->id)->delete();

        $items = [
            ['name' => 'Havells Solar Module 545wp', 'qty' => 30],
            ['name' => 'Havells Inverter Havells 5KW', 'qty' => 5],
            ['name' => 'ACDB 1-5 Kw', 'qty' => 5],
            ['name' => 'DCDB 1 In 1 out', 'qty' => 5],
            ['name' => 'Earthing Road 14 mm 1 mtr', 'qty' => 15],
            ['name' => 'Pit with Cover', 'qty' => 15],
            ['name' => 'BFC 10 Kg', 'qty' => 10],
            ['name' => 'Lightning Arrester', 'qty' => 5],
            ['name' => 'PVC 45 x 45', 'qty' => 5],
            ['name' => 'White colour Cable Tie', 'qty' => 5],
            ['name' => 'Himtech 4 sq mm 2 core Himtech AC Cable', 'qty' => 165],
            ['name' => 'Himtech 4 sq mm 1 core Himtech DC Wire', 'qty' => 150],
            ['name' => '16 sq mm 1 core Aluminium LA wire', 'qty' => 450],
            ['name' => 'TUV certified/MC4 Connector', 'qty' => 10],
            ['name' => 'Lugs Pin Type 4 sq mm', 'qty' => 30],
            ['name' => 'Lugs Ring Type 4 sq mm', 'qty' => 30],
            ['name' => 'Lugs Pin Type 6/10 sq mm', 'qty' => 30],
            ['name' => 'Lugs Ring Type 6/10 sq mm', 'qty' => 30],
            ['name' => 'C Channel Rafter 14 Feet', 'qty' => 10],
            ['name' => 'Parling Pennal 12 Feet', 'qty' => 20],
            ['name' => '4 Feet Lag', 'qty' => 10],
            ['name' => '6 Feet Lag', 'qty' => 10],
            ['name' => 'Saport Parlling 8 Feet', 'qty' => 5],
            ['name' => 'Nut Bolt 10 mm 1.5 Inch', 'qty' => 120],
            ['name' => 'Base Plate', 'qty' => 20],
            ['name' => 'End Clamp With Nut Bolt', 'qty' => 40],
            ['name' => 'Mid Clamp With Nut Bolt', 'qty' => 40],
            ['name' => 'Fastner 12 mm', 'qty' => 80],
        ];

        $otherBrandId = Brand::where('name', 'Other')->value('id');

        foreach ($items as $data) {
            $item = ItemMaster::where('name', $data['name'])->first();
            
            if ($item) {
                DB::table('kit_items')->insert([
                    'kit_id' => $kit->id,
                    'category_id' => $item->category_id,
                    'item_id' => $item->id,
                    'brand_id' => $item->brand_id ?: $otherBrandId,
                    'unit_id' => $item->unit_id,
                    'purchaseprice' => $item->purchase_price ?? 0,
                    'sellingprice' => $item->selling_price ?? 0,
                    'qty' => $data['qty'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
