<?php

namespace Database\Seeders;

use App\Models\Godown;
use App\Models\Contractor;
use Illuminate\Database\Seeder;

class GodownSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pehle ek valid contractor ID le lete hain jo humne pehle seed kiya tha
        $contractor = Contractor::first();

        if (!$contractor) {
            $this->command->error('Pehle ContractorSeeder run karein!');
            return;
        }

        $godowns = [
            [
                'name'          => 'Main Solar Godown',
                'contractor_id' => $contractor->id,
                'address'       => 'Industrial Area, Phase 2',
                'pincode'       => '492001',
                'state'         => 'CHHATTISGARH',
                'city'          => 'RAIPUR',
            ],
            [
                'name'          => 'Inverter Storage Hub',
                'contractor_id' => $contractor->id,
                'address'       => 'Near New Bus Stand',
                'pincode'       => '490001',
                'state'         => 'CHHATTISGARH',
                'city'          => 'BHILAI',
            ],
        ];

        foreach ($godowns as $godown) {
            Godown::updateOrCreate(
                ['name' => $godown['name']], // Unique name check
                [
                    'contractor_id' => $godown['contractor_id'],
                    'address'       => $godown['address'],
                    'pincode'       => $godown['pincode'],
                    'state'         => $godown['state'],
                    'city'          => $godown['city'],
                    'created_by'    => 1, // Admin ID
                ]
            );
        }
    }
}
