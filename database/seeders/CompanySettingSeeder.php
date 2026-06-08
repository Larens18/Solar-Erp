<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('company_settings')->insert([
            'id' => 1,
            'name' => 'Gupta Agro',
            'email' => 'solar.guptaagro@gmail.com',
            'phone_number' => '9425209088',
            'country' => 'India',
            'state' => 'chhattisgarh',
            'city' => 'Raipur ',
            'address' => 'Plot No 3 B, Metal Park, Phase-1, Rawabhata, Raipur (C.G.) 493221',
            'gst_no' => '22AAHFG6734E1ZO',
            'pan' => 'AAHFG6734E',
            'tan' => '',
            'ac_number' => '134751000032',
            'cin_no' => '',
            'bank_name' => ' ICICI BANK LTD',
            'ifsc_code' => ' ICIC0001347',
            'branch' => 'Pandri',
            'address_2' => 'Gupta Agro Implements, Plot No 3 B, Metal Park, Phase-1, Rawabhata, Raipur (C.G.) 493221',
            'delivery_address' => '',
            'mobile_number' => '',
            'pincode' => '493221',
            'created_at' => '2024-02-10 00:30:16',
            'updated_at' => '2025-05-29 05:04:07',
        ]);
    }
}
