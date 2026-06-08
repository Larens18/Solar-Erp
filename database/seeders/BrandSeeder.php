<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Waaree', 'Adani', 'Vikram', 'Eastman', 'Tata', 'Protonics',
            'Havells', 'Himtech' , 'Other'
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['name' => $brand],
                ['created_by' => 1]
            );
        }
    }
}
