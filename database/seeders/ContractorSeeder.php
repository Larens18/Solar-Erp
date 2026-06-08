<?php

namespace Database\Seeders;

use App\Models\Contractor;
use App\Models\District;
use App\Models\Specialization;
use Illuminate\Database\Seeder;

class ContractorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specializations = Specialization::pluck('id', 'name')->toArray();
        $districts = District::pluck('id', 'name')->toArray();

        $contractors = [
            [
                'name' => 'Shivam',
                'mobile' => '7770823880',
                'email' => 'shivam@gmail.com',
                'gst_no' => '22AAAAA0000A1Z1',
                'specializations' => ['Jjm', 'Fabrication & Structural Works'],
                'areas_of_operation' => ['Raipur', 'Durg'],
                'address' => 'Raipur, Chhattisgarh',
                'pincode' => '492001',
                'state' => 'Chhattisgarh',
                'city' => 'Raipur',
            ],
            [
                'name' => 'Bhupendra Kahar',
                'mobile' => '9406054520',
                'email' => 'bhupendra@gmail.com',
                'gst_no' => '22BBBBB1111B1Z2',
                'specializations' => ['Ssy', 'spp'],
                'areas_of_operation' => ['Bilaspur', 'Korba'],
                'address' => 'Bilaspur, Chhattisgarh',
                'pincode' => '495001',
                'state' => 'Chhattisgarh',
                'city' => 'Bilaspur',
            ],
            [
                'name' => 'Dilip Sahu',
                'mobile' => '9993168936',
                'email' => 'dilip@gmail.com',
                'gst_no' => null,
                'specializations' => ['dual pump', 'maintenance'],
                'areas_of_operation' => ['Dhamtari', 'Mahasamund'],
                'address' => 'Dhamtari, Chhattisgarh',
                'pincode' => '493773',
                'state' => 'Chhattisgarh',
                'city' => 'Dhamtari',
            ],
            [
                'name' => 'Tukesh Sahu',
                'mobile' => '6261620173',
                'email' => 'tukesh@gmail.com',
                'gst_no' => null,
                'specializations' => ['maintenance', 'Fabrication & Structural Works'],
                'areas_of_operation' => ['Raipur', 'Baloda Bazar'],
                'address' => 'Baloda Bazar, Chhattisgarh',
                'pincode' => '493332',
                'state' => 'Chhattisgarh',
                'city' => 'Baloda Bazar',
            ],
            [
                'name' => 'Jayant Kumar',
                'mobile' => '7974432938',
                'email' => 'jayant@gmail.com',
                'gst_no' => null,
                'specializations' => ['Jjm', 'biogas'],
                'areas_of_operation' => ['Rajnandgaon', 'Kabirdham'],
                'address' => 'Rajnandgaon, Chhattisgarh',
                'pincode' => '491441',
                'state' => 'Chhattisgarh',
                'city' => 'Rajnandgaon',
            ],
            [
                'name' => 'Dron Kumar',
                'mobile' => '9644855066',
                'email' => 'dron@gmail.com',
                'gst_no' => null,
                'specializations' => ['Ongrid', 'dual pump'],
                'areas_of_operation' => ['Bastar', 'Kanker'],
                'address' => 'Kanker, Chhattisgarh',
                'pincode' => '494334',
                'state' => 'Chhattisgarh',
                'city' => 'Kanker',
            ],
            [
                'name' => 'Shree Solar (Tej Prkash)',
                'mobile' => '8962720379',
                'email' => 'shreesolar@gmail.com',
                'gst_no' => '22CCCCC2222C1Z3',
                'specializations' => ['Ongrid', 'maintenance'],
                'areas_of_operation' => ['Raipur', 'Durg', 'Rajnandgaon'],
                'address' => 'Durg, Chhattisgarh',
                'pincode' => '491001',
                'state' => 'Chhattisgarh',
                'city' => 'Durg',
            ],
            [
                'name' => 'Prateek Sharma',
                'mobile' => '9067906704',
                'email' => 'prateek@gmail.com',
                'gst_no' => null,
                'specializations' => ['Jjm', 'maintenance'],
                'areas_of_operation' => ['Bhopal', 'Indore'],
                'address' => 'Bhopal, Madhya Pradesh',
                'pincode' => '462001',
                'state' => 'Madhya Pradesh',
                'city' => 'Bhopal',
            ],
            [
                'name' => 'Shiv Kumar Dubey',
                'mobile' => '8817703609',
                'email' => 'shivdubey@gmail.com',
                'gst_no' => null,
                'specializations' => ['dual pump', 'biogas'],
                'areas_of_operation' => ['Jabalpur', 'Sagar'],
                'address' => 'Jabalpur, Madhya Pradesh',
                'pincode' => '482001',
                'state' => 'Madhya Pradesh',
                'city' => 'Jabalpur',
            ],
            [
                'name' => 'Akash Garg',
                'mobile' => '6264196775',
                'email' => 'akashgarg@gmail.com',
                'gst_no' => null,
                'specializations' => ['Ssy', 'maintenance'],
                'areas_of_operation' => ['Nagpur', 'Thane'],
                'address' => 'Nagpur, Maharashtra',
                'pincode' => '440001',
                'state' => 'Maharashtra',
                'city' => 'Nagpur',
            ],
        ];

        foreach ($contractors as $data) {
            $specIds = [];
            foreach ($data['specializations'] as $specName) {
                if (isset($specializations[$specName])) {
                    $specIds[] = $specializations[$specName];
                }
            }

            $distIds = [];
            foreach ($data['areas_of_operation'] as $distName) {
                if (isset($districts[$distName])) {
                    $distIds[] = $districts[$distName];
                }
            }

            // Fallback to empty array if no matches, though name-matching is designed to succeed
            Contractor::updateOrCreate(
                ['mobile' => $data['mobile']], // Unique constraint
                [
                    'name'               => $data['name'],
                    'email'              => $data['email'],
                    'gst_no'             => $data['gst_no'],
                    'specializations'    => $specIds,
                    'areas_of_operation' => $distIds,
                    'address'            => $data['address'],
                    'pincode'            => $data['pincode'],
                    'state'              => $data['state'],
                    'city'               => $data['city'],
                    'created_by'         => 1,
                ]
            );
        }
    }
}
