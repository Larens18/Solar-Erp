<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WhatsAppSetting extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('whatsapp_settings')->insert([
            'api_key' => 'AQSWUWKXPNGUPTAAGROIMPLEMENTSEIPRCBXY4',
            'from_time' => null,
            'to_time' => null,
            'enable_api' => false,
        ]);
    }
}
