<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [

            [
                'name' => 'SolarTech Energy Pvt Ltd',
                'mobile' => '9876543210',
                'email' => 'info@solartech.com',
                'gst_no' => '24ABCDE1234F1Z5',
                'remarks' => 'Solar panel supplier',

                'address' => 'GIDC Industrial Area',
                'pincode' => '380001',
                'state' => 'Gujarat',
                'city' => 'Ahmedabad',
            ],

            [
                'name' => 'SunPower Solar Solutions',
                'mobile' => '9876501234',
                'email' => 'sales@sunpower.com',
                'gst_no' => '24PQRSX5678L1Z2',
                'remarks' => 'Inverter and battery supplier',

                'address' => 'Ring Road',
                'pincode' => '395003',
                'state' => 'Gujarat',
                'city' => 'Surat',
            ],

            [
                'name' => 'GreenVolt Renewable',
                'mobile' => '9988776655',
                'email' => 'contact@greenvolt.com',
                'gst_no' => '27LMNOP9876Q1Z7',
                'remarks' => 'Solar structure supplier',

                'address' => 'MIDC Area',
                'pincode' => '411001',
                'state' => 'Maharashtra',
                'city' => 'Pune',
            ],

            [
                'name' => 'Bright Future Solar',
                'mobile' => '9090909090',
                'email' => 'support@brightfuture.com',
                'gst_no' => '29ZXCVB4321M1Z9',
                'remarks' => 'Solar accessories supplier',

                'address' => 'Electronic City',
                'pincode' => '560100',
                'state' => 'Karnataka',
                'city' => 'Bangalore',
            ],

            [
                'name' => 'EcoSun Power Systems',
                'mobile' => '9123456789',
                'email' => 'admin@ecosun.com',
                'gst_no' => '08QWERT5678N1Z4',
                'remarks' => 'Complete solar system provider',

                'address' => 'MI Road',
                'pincode' => '302001',
                'state' => 'Rajasthan',
                'city' => 'Jaipur',
            ],

        ];

        foreach ($suppliers as $supplier) {

            Supplier::create($supplier);
        }
    }
}
