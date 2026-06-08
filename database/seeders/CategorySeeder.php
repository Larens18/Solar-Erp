<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'SOLAR PANEL', 'code' => 'SP'],
            ['name' => 'INVERTER', 'code' => 'INV'],
            ['name' => 'STRUCTURE', 'code' => 'STR'],
            ['name' => 'ACDB/DCDB', 'code' => 'DB'],
            ['name' => 'BOS', 'code' => 'BOS'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['name' => $cat['name']],
                [
                    'category_code' => $cat['code'],
                    'created_by' => 1,
                ]
            );
        }
    }
}
