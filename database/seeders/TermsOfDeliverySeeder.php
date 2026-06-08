<?php

namespace Database\Seeders;

use App\Models\TermsOfDelivery;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TermsOfDeliverySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TermsOfDelivery::Create(['name' => 'Ex-Godown']);
        TermsOfDelivery::Create(['name' => 'FOR']);
    }
}
