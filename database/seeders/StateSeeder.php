<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $states = [
            ['name'=>'Andhra Pradesh','country'=>'India','state_code'=>'AP','gst_state_code'=>'28'],
            ['name'=>'Arunachal Pradesh','country'=>'India','state_code'=>'AR','gst_state_code'=>'12'],
            ['name'=>'Assam','country'=>'India','state_code'=>'AS','gst_state_code'=>'18'],
            ['name'=>'Bihar','country'=>'India','state_code'=>'BR','gst_state_code'=>'10'],
            ['name'=>'Chhattisgarh','country'=>'India','state_code'=>'CG','gst_state_code'=>'22'],
            ['name'=>'Goa','country'=>'India','state_code'=>'GA','gst_state_code'=>'30'],
            ['name'=>'Gujarat','country'=>'India','state_code'=>'GJ','gst_state_code'=>'24'],
            ['name'=>'Haryana','country'=>'India','state_code'=>'HR','gst_state_code'=>'06'],
            ['name'=>'Himachal Pradesh','country'=>'India','state_code'=>'HP','gst_state_code'=>'02'],
            ['name'=>'Jharkhand','country'=>'India','state_code'=>'JH','gst_state_code'=>'20'],
            ['name'=>'Karnataka','country'=>'India','state_code'=>'KA','gst_state_code'=>'29'],
            ['name'=>'Kerala','country'=>'India','state_code'=>'KL','gst_state_code'=>'32'],
            ['name'=>'Madhya Pradesh','country'=>'India','state_code'=>'MP','gst_state_code'=>'23'],
            ['name'=>'Maharashtra','country'=>'India','state_code'=>'MH','gst_state_code'=>'27'],
            ['name'=>'Manipur','country'=>'India','state_code'=>'MN','gst_state_code'=>'14'],
            ['name'=>'Meghalaya','country'=>'India','state_code'=>'ML','gst_state_code'=>'17'],
            ['name'=>'Mizoram','country'=>'India','state_code'=>'MZ','gst_state_code'=>'15'],
            ['name'=>'Nagaland','country'=>'India','state_code'=>'NL','gst_state_code'=>'13'],
            ['name'=>'Odisha','country'=>'India','state_code'=>'OD','gst_state_code'=>'21'],
            ['name'=>'Punjab','country'=>'India','state_code'=>'PB','gst_state_code'=>'03'],
            ['name'=>'Rajasthan','country'=>'India','state_code'=>'RJ','gst_state_code'=>'08'],
            ['name'=>'Sikkim','country'=>'India','state_code'=>'SK','gst_state_code'=>'11'],
            ['name'=>'Tamil Nadu','country'=>'India','state_code'=>'TN','gst_state_code'=>'33'],
            ['name'=>'Telangana','country'=>'India','state_code'=>'TS','gst_state_code'=>'36'],
            ['name'=>'Tripura','country'=>'India','state_code'=>'TR','gst_state_code'=>'16'],
            ['name'=>'Uttar Pradesh','country'=>'India','state_code'=>'UP','gst_state_code'=>'09'],
            ['name'=>'Uttarakhand','country'=>'India','state_code'=>'UK','gst_state_code'=>'05'],
            ['name'=>'West Bengal','country'=>'India','state_code'=>'WB','gst_state_code'=>'19'],

            ['name'=>'Andaman and Nicobar Islands','country'=>'India','state_code'=>'AN','gst_state_code'=>'35'],
            ['name'=>'Chandigarh','country'=>'India','state_code'=>'CH','gst_state_code'=>'04'],
            ['name'=>'Dadra and Nagar Haveli and Daman and Diu','country'=>'India','state_code'=>'DN','gst_state_code'=>'26'],
            ['name'=>'Delhi','country'=>'India','state_code'=>'DL','gst_state_code'=>'07'],
            ['name'=>'Jammu and Kashmir','country'=>'India','state_code'=>'JK','gst_state_code'=>'01'],
            ['name'=>'Ladakh','country'=>'India','state_code'=>'LA','gst_state_code'=>'38'],
            ['name'=>'Lakshadweep','country'=>'India','state_code'=>'LD','gst_state_code'=>'31'],
            ['name'=>'Puducherry','country'=>'India','state_code'=>'PY','gst_state_code'=>'34'],
        ];

        foreach ($states as $state) {
            DB::table('states')->insert([
                'name' => $state['name'],
                'country' => $state['country'],
                'state_code' => $state['state_code'],
                'gst_state_code' => $state['gst_state_code'],
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}