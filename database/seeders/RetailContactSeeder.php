<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RetailContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'first_name' => 'Aarav', 'last_name' => 'Sharma', 'gender' => 'Male',
                'phone' => '9810012345', 'alternate_phone' => '01123456789',
                'email' => 'aarav.sharma@example.com',
                'contact_type' => 'Individual', 'company_name' => null, 'designation' => null,
                'address_line_1' => '12, Lajpat Nagar', 'address_line_2' => 'Block A',
                'district' => 'New Delhi', 'state' => 'Delhi', 'pincode' => '110024',
                'source' => 'Website', 'interest' => 'Solar Rooftop Installation - Residential',
                'notes' => 'Interested in 5 kW residential rooftop system. Has south-facing roof.',
            ],
            [
                'first_name' => 'Priya', 'last_name' => 'Verma', 'gender' => 'Female',
                'phone' => '9821567890', 'alternate_phone' => null,
                'email' => 'priya.verma@example.com',
                'contact_type' => 'Individual', 'company_name' => null, 'designation' => null,
                'address_line_1' => '45, Sector 18', 'address_line_2' => null,
                'district' => 'Noida', 'state' => 'Uttar Pradesh', 'pincode' => '201301',
                'source' => 'Reference', 'interest' => 'Solar Water Heater Project',
                'notes' => 'Referred by Mr. Singh. Wants 200L solar water heater.',
            ],
            [
                'first_name' => 'Rohan', 'last_name' => 'Patel', 'gender' => 'Male',
                'phone' => '9876512340', 'alternate_phone' => '02226667788',
                'email' => 'rohan.patel@suryaenterprises.in',
                'contact_type' => 'Business', 'company_name' => 'Surya Enterprises Pvt Ltd', 'designation' => 'Director',
                'address_line_1' => '301, Lokhandwala Complex', 'address_line_2' => 'Andheri West',
                'district' => 'Mumbai', 'state' => 'Maharashtra', 'pincode' => '400053',
                'source' => 'Exhibition', 'interest' => 'Solar Rooftop Installation - Commercial',
                'notes' => 'Met at REI Expo 2026. Looking for 50 kW commercial rooftop.',
            ],
            [
                'first_name' => 'Ananya', 'last_name' => 'Iyer', 'gender' => 'Female',
                'phone' => '9845098450', 'alternate_phone' => null,
                'email' => 'ananya.iyer@example.com',
                'contact_type' => 'Individual', 'company_name' => null, 'designation' => null,
                'address_line_1' => '78, 4th Cross', 'address_line_2' => 'Indiranagar',
                'district' => 'Bengaluru', 'state' => 'Karnataka', 'pincode' => '560038',
                'source' => 'Social Media', 'interest' => 'Off-Grid Solar System Setup',
                'notes' => 'Has weekend home in outskirts; wants off-grid 3 kW system.',
            ],
            [
                'first_name' => 'Vikram', 'last_name' => 'Singh', 'gender' => 'Male',
                'phone' => '9988776655', 'alternate_phone' => null,
                'email' => 'vikram.singh@example.com',
                'contact_type' => 'Individual', 'company_name' => null, 'designation' => 'Farmer',
                'address_line_1' => 'Village Bhadson', 'address_line_2' => 'Tehsil Patiala',
                'district' => 'Patiala', 'state' => 'Punjab', 'pincode' => '147001',
                'source' => 'Walk-in', 'interest' => 'Solar Pump Installation Project',
                'notes' => 'Needs 7.5 HP solar pump for 5 acres of wheat farm.',
            ],
            [
                'first_name' => 'Meera', 'last_name' => 'Nair', 'gender' => 'Female',
                'phone' => '9447011223', 'alternate_phone' => null,
                'email' => 'meera.nair@bharatfoods.in',
                'contact_type' => 'Business', 'company_name' => 'Bharat Foods Pvt Ltd', 'designation' => 'Operations Head',
                'address_line_1' => 'Plot 22, KINFRA Park', 'address_line_2' => null,
                'district' => 'Kochi', 'state' => 'Kerala', 'pincode' => '683503',
                'source' => 'Cold Call', 'interest' => 'Industrial Solar Power Plant',
                'notes' => 'Factory has 800 kW load; evaluating captive solar plant.',
            ],
            [
                'first_name' => 'Kabir', 'last_name' => 'Mehta', 'gender' => 'Male',
                'phone' => '9712345678', 'alternate_phone' => null,
                'email' => 'kabir.mehta@example.com',
                'contact_type' => 'Individual', 'company_name' => null, 'designation' => null,
                'address_line_1' => 'B-204, Shyamal Cross Road', 'address_line_2' => 'Satellite',
                'district' => 'Ahmedabad', 'state' => 'Gujarat', 'pincode' => '380015',
                'source' => 'Website', 'interest' => 'On-Grid Solar System Setup',
                'notes' => 'Wants net metering option; bungalow with 3 kW connection.',
            ],
            [
                'first_name' => 'Saanvi', 'last_name' => 'Reddy', 'gender' => 'Female',
                'phone' => '9000456789', 'alternate_phone' => '04023456789',
                'email' => 'saanvi.reddy@example.com',
                'contact_type' => 'Individual', 'company_name' => null, 'designation' => null,
                'address_line_1' => 'Flat 502, Hilltop Apartments', 'address_line_2' => 'Banjara Hills',
                'district' => 'Hyderabad', 'state' => 'Telangana', 'pincode' => '500034',
                'source' => 'Reference', 'interest' => 'Solar Water Heater Project',
                'notes' => 'Apartment association installation; 8 units interested.',
            ],
            [
                'first_name' => 'Arjun', 'last_name' => 'Kapoor', 'gender' => 'Male',
                'phone' => '9555012345', 'alternate_phone' => null,
                'email' => null,
                'contact_type' => 'Individual', 'company_name' => null, 'designation' => null,
                'address_line_1' => '15, Civil Lines', 'address_line_2' => null,
                'district' => 'Jaipur', 'state' => 'Rajasthan', 'pincode' => '302006',
                'source' => 'Advertisement', 'interest' => 'Solar Street Light Installation',
                'notes' => 'Local panchayat enquiry for 25 street lights.',
            ],
            [
                'first_name' => 'Neha', 'last_name' => 'Banerjee', 'gender' => 'Female',
                'phone' => '9831122334', 'alternate_phone' => null,
                'email' => 'neha.banerjee@example.com',
                'contact_type' => 'Individual', 'company_name' => null, 'designation' => 'Architect',
                'address_line_1' => 'CF-12, Salt Lake', 'address_line_2' => 'Sector I',
                'district' => 'Kolkata', 'state' => 'West Bengal', 'pincode' => '700064',
                'source' => 'Social Media', 'interest' => 'Solar Rooftop Installation - Residential',
                'notes' => 'Designing eco-home; needs full rooftop solar package.',
            ],
            [
                'first_name' => 'Rajesh', 'last_name' => 'Kumar', 'gender' => 'Male',
                'phone' => '9123456780', 'alternate_phone' => null,
                'email' => 'rajesh.kumar@greentech.in',
                'contact_type' => 'Business', 'company_name' => 'GreenTech Solutions', 'designation' => 'CEO',
                'address_line_1' => 'Office 14, Cyber Hub', 'address_line_2' => 'DLF Phase 3',
                'district' => 'Gurugram', 'state' => 'Haryana', 'pincode' => '122002',
                'source' => 'Reference', 'interest' => 'Ground Mounted Solar Power Plant',
                'notes' => 'Has 5 acres land in Bhiwadi; planning 1 MW ground-mount.',
            ],
            [
                'first_name' => 'Ishita', 'last_name' => 'Joshi', 'gender' => 'Female',
                'phone' => '9665544332', 'alternate_phone' => null,
                'email' => 'ishita.joshi@example.com',
                'contact_type' => 'Individual', 'company_name' => null, 'designation' => null,
                'address_line_1' => '101, Model Colony', 'address_line_2' => null,
                'district' => 'Pune', 'state' => 'Maharashtra', 'pincode' => '411016',
                'source' => 'Walk-in', 'interest' => 'Solar Mini Grid Project',
                'notes' => 'Community housing society; 30 homes interested in mini-grid.',
            ],
        ];

        foreach ($contacts as $c) {
            DB::table('retail_contacts')->updateOrInsert(
                ['phone' => $c['phone']],
                array_merge($c, [
                    'country'    => 'India',
                    'status'     => 'Active',
                    'created_by' => 1,
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }

        $this->command->info('Retail Contacts seeded successfully!');
    }
}
