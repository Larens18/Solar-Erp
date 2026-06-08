<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GovtBomMasterSeeder extends Seeder
{
    public function run(): void
    {
        $boms = [
            ['name' => 'Standard Solar Pump Kit (Govt)', 'description' => 'Default bill of materials for a government solar pump site.'],
            ['name' => 'Solar Street Light Set (Govt)',  'description' => 'Pole, luminaire, panel and battery set for a street-light site.'],
        ];

        // Seed line items only if there is real inventory to reference
        // (BomItemExpander would otherwise drop rows for missing items).
        $itemIds = DB::table('item_masters')->whereNull('deleted_at')->orderBy('id')->limit(3)->pluck('id')->all();

        foreach ($boms as $bom) {
            $id = DB::table('govt_bom_masters')->where('name', $bom['name'])->value('id');
            if ($id) {
                DB::table('govt_bom_masters')->where('id', $id)
                    ->update(['description' => $bom['description'], 'status' => 'Active', 'updated_at' => now()]);
            } else {
                $id = DB::table('govt_bom_masters')->insertGetId([
                    'name' => $bom['name'], 'description' => $bom['description'], 'status' => 'Active',
                    'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            DB::table('govt_bom_master_items')->where('govt_bom_master_id', $id)->delete();
            foreach ($itemIds as $sort => $itemId) {
                DB::table('govt_bom_master_items')->insert([
                    'govt_bom_master_id' => $id,
                    'ref_type' => 'item', 'ref_id' => $itemId,
                    'source_kit_id' => null, 'source_path' => null,
                    'qty' => ($sort + 1), 'remark' => null, 'sort_order' => $sort,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }

        $this->command?->info('Government BOM Masters seeded (' . count($itemIds) . ' item line(s) each where inventory exists).');
    }
}
