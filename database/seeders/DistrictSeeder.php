<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key constraints to allow truncating
        Schema::disableForeignKeyConstraints();
        DB::table('districts')->truncate();
        Schema::enableForeignKeyConstraints();

        $cgState = DB::table('states')->where('name', 'Chhattisgarh')->first();
        $mpState = DB::table('states')->where('name', 'Madhya Pradesh')->first();
        $mhState = DB::table('states')->where('name', 'Maharashtra')->first();

        $districts = [];

        // Chhattisgarh Districts
        if ($cgState) {
            $cgDistricts = [
                'Raipur', 'Durg', 'Bilaspur', 'Bastar', 'Janjgir-Champa', 'Korba', 'Raigarh', 
                'Rajnandgaon', 'Kabirdham', 'Mahasamund', 'Dhamtari', 'Kanker', 'Dantewada', 
                'Bijapur', 'Narayanpur', 'Sukma', 'Kondagaon', 'Balod', 'Bemetara', 'Baloda Bazar', 
                'Gariaband', 'Mungeli', 'Surajpur', 'Balrampur', 'Jashpur', 'Koriya', 
                'Gaurela-Pendra-Marwahi', 'Manendragarh-Chirmiri-Bharatpur', 
                'Mohla-Manpur-Ambagarh Chowki', 'Sakti', 'Sarangarh-Bilaigarh', 'Khairagarh-Chhuikhadan-Gandai'
            ];
            foreach ($cgDistricts as $name) {
                $districts[] = [
                    'name' => $name,
                    'state_id' => $cgState->id,
                    'remark' => 'Seeded automatically',
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
        }

        // Madhya Pradesh Districts
        if ($mpState) {
            $mpDistricts = [
                'Bhopal', 'Indore', 'Jabalpur', 'Gwalior', 'Ujjain', 'Sagar', 'Rewa', 'Satna', 
                'Singrauli', 'Sidhi', 'Shahdol', 'Anuppur', 'Umaria', 'Katni', 'Dindori', 
                'Mandla', 'Balaghat', 'Seoni', 'Chhindwara', 'Narsinghpur', 'Narmadapuram', 
                'Betul', 'Harda', 'Raisen', 'Sehore', 'Vidisha', 'Rajgarh', 'Shajapur', 
                'Dewas', 'Khandwa', 'Khargone', 'Burhanpur', 'Barwani', 'Dhar', 'Alirajpur', 
                'Jhabua', 'Ratlam', 'Mandsaur', 'Neemuch', 'Sheopur', 'Morena', 'Bhind', 
                'Datia', 'Shivpuri', 'Guna', 'Ashoknagar', 'Tikamgarh', 'Chhatarpur', 
                'Panna', 'Damoh', 'Niwari', 'Mauganj', 'Pandhurna', 'Maihar'
            ];
            foreach ($mpDistricts as $name) {
                $districts[] = [
                    'name' => $name,
                    'state_id' => $mpState->id,
                    'remark' => 'Seeded automatically',
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
        }

        // Maharashtra Districts
        if ($mhState) {
            $mhDistricts = [
                'Mumbai City', 'Mumbai Suburban', 'Thane', 'Palghar', 'Raigad', 'Ratnagiri', 
                'Sindhudurg', 'Nashik', 'Dhule', 'Nandurbar', 'Jalgaon', 'Ahmednagar', 'Pune', 
                'Satara', 'Sangli', 'Solapur', 'Kolhapur', 'Chhatrapati Sambhajinagar', 'Jalna', 
                'Parbhani', 'Hingoli', 'Beed', 'Nanded', 'Dharashiv', 'Latur', 'Amravati', 
                'Buldhana', 'Akola', 'Washim', 'Yavatmal', 'Nagpur', 'Wardha', 'Bhandara', 
                'Gondia', 'Chandrapur', 'Gadchiroli'
            ];
            foreach ($mhDistricts as $name) {
                $districts[] = [
                    'name' => $name,
                    'state_id' => $mhState->id,
                    'remark' => 'Seeded automatically',
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
        }

        if (!empty($districts)) {
            DB::table('districts')->insert($districts);
        }
    }
}
