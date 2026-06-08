<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\ItemMaster;

class ItemMasterSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // --- SOLAR PANEL (Category 1) ---
            ['name' => 'Havells Solar Module 545wp', 'cat' => 'SOLAR PANEL', 'brand' => 'Havells', 'unit' => 'NOS'],
            ['name' => 'Waaree 535 wp', 'cat' => 'SOLAR PANEL', 'brand' => 'Waaree', 'unit' => 'NOS'],
            ['name' => 'Waaree 520 wp mono DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Waaree', 'unit' => 'NOS'],
            ['name' => 'Adani 540 wp Bifacial Huf Cut DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Adani', 'unit' => 'NOS'],
            ['name' => 'Adani 565 wp Bifacial Huf Cut DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Adani', 'unit' => 'NOS'],
            ['name' => 'Adani 570 wp Bifacial Huf Cut DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Adani', 'unit' => 'NOS'],
            ['name' => 'Adani 575 wp Bifacial Huf Cut DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Adani', 'unit' => 'NOS'],
            ['name' => 'Vikram 575 wp Bifacial Topcon Non DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Vikram', 'unit' => 'NOS'],
            ['name' => 'Adani 580 wp Bifacial Topcon DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Adani', 'unit' => 'NOS'],
            ['name' => 'Waaree 580 wp Topcon Non DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Waaree', 'unit' => 'NOS'],
            ['name' => 'Vikram 585 wp Bifacial Topcon Non DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Vikram', 'unit' => 'NOS'],
            ['name' => 'Adani 605 wp Bifacial huf Cut Non DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Adani', 'unit' => 'NOS'],
            ['name' => 'Adani 615 wp Bifacial Huf Cut Non DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Adani', 'unit' => 'NOS'],
            ['name' => 'Eastman 590 wp Module Non DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Eastman', 'unit' => 'NOS'],
            ['name' => 'Tata 580 Tata DCR', 'cat' => 'SOLAR PANEL', 'brand' => 'Tata', 'unit' => 'NOS'],

            // --- INVERTER (Category 2) ---
            ['name' => 'Havells Inverter Havells 5KW', 'cat' => 'INVERTER', 'brand' => 'Havells', 'unit' => 'NOS'],
            ['name' => 'Eastman 3 Kw', 'cat' => 'INVERTER', 'brand' => 'Eastman', 'unit' => 'NOS'],
            ['name' => 'Eastman 5 Kw', 'cat' => 'INVERTER', 'brand' => 'Eastman', 'unit' => 'NOS'],
            ['name' => 'Eastman 10 Kw', 'cat' => 'INVERTER', 'brand' => 'Eastman', 'unit' => 'NOS'],
            ['name' => 'Eastman 8 Kw', 'cat' => 'INVERTER', 'brand' => 'Eastman', 'unit' => 'NOS'],
            ['name' => 'Eastman 15 Kw', 'cat' => 'INVERTER', 'brand' => 'Eastman', 'unit' => 'NOS'],
            ['name' => 'Eastman 20 Kw', 'cat' => 'INVERTER', 'brand' => 'Eastman', 'unit' => 'NOS'],
            ['name' => ' Protonics 3 Kw', 'cat' => 'INVERTER', 'brand' => 'Protonics', 'unit' => 'NOS'],
            ['name' => ' Protonics 5 Kw', 'cat' => 'INVERTER', 'brand' => 'Protonics', 'unit' => 'NOS'],
            ['name' => ' Protonics 8 Kw', 'cat' => 'INVERTER', 'brand' => 'Protonics', 'unit' => 'NOS'],
            ['name' => ' Protonics 10 Kw', 'cat' => 'INVERTER', 'brand' => 'Protonics', 'unit' => 'NOS'],

            // --- ACDB/DCDB (Category 4) ---
            ['name' => 'ACDB 1-5 Kw', 'cat' => 'ACDB/DCDB', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'DCDB 1 In 1 out', 'cat' => 'ACDB/DCDB', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'ACDB / DCDB Single In Singlr Out', 'cat' => 'ACDB/DCDB', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'ACDB / DCDB 2 In 2 Out', 'cat' => 'ACDB/DCDB', 'brand' => null, 'unit' => 'NOS'],

            // --- BOS (Category 5) ---
            ['name' => 'Earthing Road 14 mm 1 mtr', 'cat' => 'BOS', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Pit with Cover', 'cat' => 'BOS', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'BFC 10 Kg', 'cat' => 'BOS', 'brand' => null, 'unit' => 'BAG'],
            ['name' => 'Lightning Arrester', 'cat' => 'BOS', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'PVC 45 x 45', 'cat' => 'BOS', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'White colour Cable Tie', 'cat' => 'BOS', 'brand' => null, 'unit' => 'PKT'],
            ['name' => 'Himtech 4 sq mm 2 core Himtech AC Cable', 'cat' => 'BOS', 'brand' => 'Himtech', 'unit' => 'MTR'],
            ['name' => 'Himtech 4 sq mm 1 core Himtech DC Wire', 'cat' => 'BOS', 'brand' => 'Himtech', 'unit' => 'MTR'],
            ['name' => '16 sq mm 1 core Aluminium LA wire', 'cat' => 'BOS', 'brand' => null, 'unit' => 'MTR'],
            ['name' => 'TUV certified/MC4 Connector', 'cat' => 'BOS', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Lugs Pin Type 4 sq mm', 'cat' => 'BOS', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Lugs Ring Type 4 sq mm', 'cat' => 'BOS', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Lugs Pin Type 6/10 sq mm', 'cat' => 'BOS', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Lugs Ring Type 6/10 sq mm', 'cat' => 'BOS', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Earthing Patti', 'cat' => 'BOS', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'BFC', 'cat' => 'BOS', 'brand' => null, 'unit' => 'BAG'],

            // --- STRUCTURE (Category 3) ---
            ['name' => 'C Channel Rafter 14 Feet', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Parling Pennal 12 Feet', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'NOS'],
            ['name' => '4 Feet Lag', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'NOS'],
            ['name' => '6 Feet Lag', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Saport Parlling 8 Feet', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Nut Bolt 10 mm 1.5 Inch', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Base Plate', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'End Clamp With Nut Bolt', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Mid Clamp With Nut Bolt', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'Fastner 12 mm', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'NOS'],
            ['name' => 'C Channel Jointer R', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'SET'],
            ['name' => 'Hanger', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'SET'],
            ['name' => 'Mono Rail', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'SET'],
            ['name' => 'Rafter', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'SET'],
            ['name' => 'Parling', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'SET'],
            ['name' => 'Strut Jointer', 'cat' => 'STRUCTURE', 'brand' => null, 'unit' => 'SET'],
        ];

        foreach ($items as $i) {
            $categoryId = Category::where('name', $i['cat'])->value('id');
            $brandName = $i['brand'] ?: 'Other';
            $brandId = Brand::where('name', $brandName)->value('id');
            $unitId = Unit::where('code', $i['unit'])->value('id');

            // To avoid duplicates, check if the item exists with the brand name removed (original name)
            // or if it already exists with the new name.
            $newName = $i['name'];
            $originalName = $brandName !== 'Other' ? trim(str_ireplace($brandName . ' ', '', $newName)) : $newName;

            $item = ItemMaster::where('name', $originalName)->first();
            if ($item && $item->name !== $newName) {
                $item->update(['name' => $newName]);
            }

            $purchasePrice = $i['purchase_price'] ?? rand(1000, 5000);
            $margin = $i['margin_percentage'] ?? rand(10, 30);
            $sellingPrice = $i['selling_price'] ?? round($purchasePrice + ($purchasePrice * ($margin / 100)), 2);
            
            // Fetch a random HSN code from HsnMaster to link GST properly
            $hsnRecord = \App\Models\HsnMaster::inRandomOrder()->first();
            $hsnCode = $i['hsn_code'] ?? ($hsnRecord ? $hsnRecord->hsn_code : 'HSN001');

            ItemMaster::updateOrCreate(
                ['name' => $newName],
                [
                    'category_id' => $categoryId,
                    'brand_id' => $brandId ?? 0,
                    'unit_id' => $unitId,
                    'hsn_code' => $hsnCode,
                    'purchase_price' => $purchasePrice,
                    'selling_price' => $sellingPrice,
                    'margin_percentage' => $margin,
                    'status' => 'active'
                ]
            );
        }
    }
}