<?php

namespace Database\Seeders;

use App\Models\PlaceholderMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlaceholderMasterSeeder extends Seeder
{
    public function run(): void
    {
        $placeholders = [
            '[First Name]',
            '[Last Name]',
            '[Gender]',
            '[Phone]',
            '[Alternate Phone]',
            '[Email]',
            '[Dealer Name]',
            '[Quotation No]',
            '[Sales Order No]',
            '[Dispatch No]',
            '[Date]',
        ];

        foreach ($placeholders as $placeholder) {
            PlaceholderMaster::firstOrCreate(['name' => $placeholder]);
        }
    }
}
