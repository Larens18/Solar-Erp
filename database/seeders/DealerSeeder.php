<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DealerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $dealers = [
            [
                'name' => 'AC Solar',
                'mobile' => '9000000000',
                'email' => 'acsolar@gmail.com',
                'gst_no' => '22ACSLR1234A1Z1',
                'pan' => 'ACSLR1234A',
                'remarks' => 'Active dealer for solar panels',
                'address' => '101, Solar Heights, GE Road, Raipur',
                'pincode' => '492001',
                'state' => 'Chhattisgarh',
                'city' => 'Raipur',
            ],
            [
                'name' => 'Bala Ji Solar',
                'mobile' => '9000000001',
                'email' => 'balajisolar@gmail.com',
                'gst_no' => '22BALAJ1234B1Z2',
                'pan' => 'BALAJ1234B',
                'remarks' => 'Top distributor in Durg region',
                'address' => '202, Balaji Complex, Station Road, Durg',
                'pincode' => '491001',
                'state' => 'Chhattisgarh',
                'city' => 'Durg',
            ],
            [
                'name' => 'DC Solar',
                'mobile' => '9000000002',
                'email' => 'dcsolar@gmail.com',
                'gst_no' => '22DCSOL1234C1Z3',
                'pan' => 'DCSOL1234C',
                'remarks' => 'Authorized seller for DC systems',
                'address' => 'Main Road, Jagdalpur',
                'pincode' => '494001',
                'state' => 'Chhattisgarh',
                'city' => 'Jagdalpur',
            ],
            [
                'name' => 'Devendra Mahapatra',
                'mobile' => '9000000003',
                'email' => 'devendra@gmail.com',
                'gst_no' => '22DEVMA1234D1Z4',
                'pan' => 'DEVMA1234D',
                'remarks' => 'Retail solar contractor',
                'address' => 'Mahapatra Bhawan, Link Road, Bilaspur',
                'pincode' => '495001',
                'state' => 'Chhattisgarh',
                'city' => 'Bilaspur',
            ],
            [
                'name' => 'Galaxy Buildcare Pvt. Ltd',
                'mobile' => '9000000004',
                'email' => 'galaxybuildcare@gmail.com',
                'gst_no' => '23GALAX1234E1Z5',
                'pan' => 'GALAX1234E',
                'remarks' => 'Deals in green buildings and solar installations',
                'address' => 'Sector C, Shahpura, Bhopal',
                'pincode' => '462001',
                'state' => 'Madhya Pradesh',
                'city' => 'Bhopal',
            ],
            [
                'name' => 'Himanchal Enterprise',
                'mobile' => '9000000005',
                'email' => 'himanchal@gmail.com',
                'gst_no' => '02HIMAN1234F1Z6',
                'pan' => 'HIMAN1234F',
                'remarks' => 'Deals in hilly area solar pumps',
                'address' => 'Mall Road, Shimla',
                'pincode' => '171001',
                'state' => 'Himachal Pradesh',
                'city' => 'Shimla',
            ],
            [
                'name' => 'JMD Solar',
                'mobile' => '9000000006',
                'email' => 'jmdsolar@gmail.com',
                'gst_no' => '09JMDSL1234G1Z7',
                'pan' => 'JMDSL1234G',
                'remarks' => 'Solar distributor',
                'address' => 'Noida Sector 62',
                'pincode' => '201301',
                'state' => 'Uttar Pradesh',
                'city' => 'Noida',
            ],
            [
                'name' => 'JMD Solar Solution',
                'mobile' => '9000000007',
                'email' => 'jmdsolarsolution@gmail.com',
                'gst_no' => '09JMDSL2345H1Z8',
                'pan' => 'JMDSL2345H',
                'remarks' => 'Solar installation services',
                'address' => 'Hazratganj, Lucknow',
                'pincode' => '226001',
                'state' => 'Uttar Pradesh',
                'city' => 'Lucknow',
            ],
            [
                'name' => 'Kedarnath Traders',
                'mobile' => '9000000008',
                'email' => 'kedarnath@gmail.com',
                'gst_no' => '05KEDAR1234I1Z9',
                'pan' => 'KEDAR1234I',
                'remarks' => 'General supplier and solar partner',
                'address' => 'Haridwar Bypass, Dehradun',
                'pincode' => '248001',
                'state' => 'Uttarakhand',
                'city' => 'Dehradun',
            ],
            [
                'name' => 'Mahamaya Energy',
                'mobile' => '9000000009',
                'email' => 'mahamaya@gmail.com',
                'gst_no' => '22MAHAM1234J1ZA',
                'pan' => 'MAHAM1234J',
                'remarks' => 'Specialist in solar street lighting',
                'address' => 'Ring Road No. 2, Bilaspur',
                'pincode' => '495001',
                'state' => 'Chhattisgarh',
                'city' => 'Bilaspur',
            ],
            [
                'name' => 'Max Solar',
                'mobile' => '9000000010',
                'email' => 'maxsolar@gmail.com',
                'gst_no' => '27MAXSL1234K1ZB',
                'pan' => 'MAXSL1234K',
                'remarks' => 'Wholesaler of solar panels and inverters',
                'address' => 'MIDC, Andheri East, Mumbai',
                'pincode' => '400069',
                'state' => 'Maharashtra',
                'city' => 'Mumbai',
            ],
            [
                'name' => 'P V Associates',
                'mobile' => '9000000011',
                'email' => 'pvassociates@gmail.com',
                'gst_no' => '27PVASC1234L1ZC',
                'pan' => 'PVASC1234L',
                'remarks' => 'Consulting engineers and solar developers',
                'address' => 'Deccan Gymkhana, Pune',
                'pincode' => '411004',
                'state' => 'Maharashtra',
                'city' => 'Pune',
            ],
            [
                'name' => 'Shaktinath Mishra',
                'mobile' => '9000000012',
                'email' => 'shaktinath@gmail.com',
                'gst_no' => '10SHAKT1234M1ZD',
                'pan' => 'SHAKT1234M',
                'remarks' => 'Agricultural solar solution provider',
                'address' => 'Fraser Road, Patna',
                'pincode' => '800001',
                'state' => 'Bihar',
                'city' => 'Patna',
            ],
            [
                'name' => 'Shanvi Power Solar',
                'mobile' => '9000000013',
                'email' => 'shanvipower@gmail.com',
                'gst_no' => '22SHANV1234N1ZE',
                'pan' => 'SHANV1234N',
                'remarks' => 'Sub-dealer for rural solar pump scheme',
                'address' => 'Main Market, Korba',
                'pincode' => '495677',
                'state' => 'Chhattisgarh',
                'city' => 'Korba',
            ],
            [
                'name' => 'Subham Goyal',
                'mobile' => '9000000014',
                'email' => 'subhamgoyal@gmail.com',
                'gst_no' => '07SUBHA1234O1ZF',
                'pan' => 'SUBHA1234O',
                'remarks' => 'Solar panels distributor',
                'address' => 'Connaught Place, New Delhi',
                'pincode' => '110001',
                'state' => 'Delhi',
                'city' => 'Delhi',
            ],
            [
                'name' => 'Test Dealer',
                'mobile' => '9000000015',
                'email' => 'testdealer@gmail.com',
                'gst_no' => '22TESTD1234P1ZG',
                'pan' => 'TESTD1234P',
                'remarks' => 'Demo/Testing account for Gupta Agro system',
                'address' => 'VIP Road, Raipur',
                'pincode' => '492015',
                'state' => 'Chhattisgarh',
                'city' => 'Raipur',
            ],
            [
                'name' => 'Urvarit Agro Pvt. Ltd',
                'mobile' => '9000000016',
                'email' => 'urvaritagro@gmail.com',
                'gst_no' => '22URVAR1234Q1ZH',
                'pan' => 'URVAR1234Q',
                'remarks' => 'Agro and Solar allied business',
                'address' => 'Tatibandh, Raipur',
                'pincode' => '492099',
                'state' => 'Chhattisgarh',
                'city' => 'Raipur',
            ],
        ];

        foreach ($dealers as $data) {
            $name = $data['name'];
            $email = $data['email'];
            $mobile = $data['mobile'];

            // Check if user already exists
            $user = DB::table('users')->where('email', $email)->orWhere('mobile', $mobile)->first();
            if ($user) {
                $userId = $user->id;
                DB::table('users')->where('id', $userId)->update([
                    'first_name' => $name,
                    'email' => $email,
                    'mobile' => $mobile,
                    'user_type' => 'dealer',
                    'password' => Hash::make('Success2026$'),
                    'updated_at' => Carbon::now(),
                ]);
            } else {
                $userId = DB::table('users')->insertGetId([
                    'first_name' => $name,
                    'email' => $email,
                    'mobile' => $mobile,
                    'user_type' => 'dealer',
                    'password' => Hash::make('Success2026$'),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            // Check if dealer already exists
            $dealer = DB::table('dealers')->where('email', $email)->orWhere('mobile', $mobile)->first();
            if ($dealer) {
                DB::table('dealers')->where('id', $dealer->id)->update([
                    'name' => $name,
                    'mobile' => $mobile,
                    'email' => $email,
                    'gst_no' => $data['gst_no'],
                    'pan' => $data['pan'],
                    'remarks' => $data['remarks'],
                    'address' => $data['address'],
                    'pincode' => $data['pincode'],
                    'state' => $data['state'],
                    'city' => $data['city'],
                    'user_id' => $userId,
                    'updated_at' => Carbon::now(),
                ]);
            } else {
                DB::table('dealers')->insert([
                    'name' => $name,
                    'mobile' => $mobile,
                    'email' => $email,
                    'gst_no' => $data['gst_no'],
                    'pan' => $data['pan'],
                    'remarks' => $data['remarks'],
                    'address' => $data['address'],
                    'pincode' => $data['pincode'],
                    'state' => $data['state'],
                    'city' => $data['city'],
                    'user_id' => $userId,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
