<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EnquirySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Delete existing seeded enquiries to prevent duplicate entry errors
        $enqNos = array (
  0 => 'ENQ2627-000001',
  1 => 'ENQ2627-000002',
  2 => 'ENQ2627-000003',
);
        $existingEnquiries = DB::table('enquiries')->whereIn('enq_no', $enqNos)->get();
        if ($existingEnquiries->isNotEmpty()) {
            $existingIds = $existingEnquiries->pluck('id')->toArray();
            DB::table('enquiry_items')->whereIn('enquiry_id', $existingIds)->delete();
            DB::table('enquiries')->whereIn('id', $existingIds)->delete();
        }

        // =========================
        // Enquiry: ENQ2627-000001
        // =========================
        $enquiryId = DB::table('enquiries')->insertGetId([
            'enq_no' => 'ENQ2627-000001',
            'enq_date' => '2026-05-22',
            'dealer_id' => 1,
            'enquiry_created_by' => 3,
            'dealer_mobile' => '9000000000',
            'dealer_email' => 'acsolar@gmail.com',
            'dealer_state' => 'Chhattisgarh',
            'dealer_city' => 'Raipur',
            'user_id' => 1,
            'source' => 'App',
            'priority' => 'High',
            'grand_total_amount' => 244143.00,
            'remarks' => null,
            'last_followup_date' => null,
            'next_followup_date' => null,
            'enquiry_name' => 'Solar Pump Installation Raipur',
            'enquiry_description' => null,
            'status' => 'New',
            'created_at' => '2026-05-22 07:21:15',
            'updated_at' => '2026-05-22 07:21:15',
        ]);

        DB::table('enquiry_items')->insert([
            [
                'enquiry_id' => $enquiryId,
                'ref_id' => 965,
                'type' => 'item',
                'item_name' => '0.50 HP 13 STAGE SUB. PUMP (Trd)',
                'category_capacity' => 'Submersible Pump',
                'qty' => 1.00,
                'unit' => 'Nos',
                'price' => 121901.15,
                'rate' => 121901.15,
                'quote_price' => 121901.15,
                'total_amount' => 143843.36,
                'hsn_code' => '85371000',
                'remark' => null,
                'status' => 'New',
                'created_at' => '2026-05-22 07:21:15',
                'updated_at' => '2026-05-22 07:21:15',
            ],
            [
                'enquiry_id' => $enquiryId,
                'ref_id' => 1,
                'type' => 'kit',
                'item_name' => '1 HP Solar Pump Kit',
                'category_capacity' => '1 HP',
                'qty' => 1.00,
                'unit' => 'Sets',
                'price' => 85000.00,
                'rate' => 85000.00,
                'quote_price' => 85000.00,
                'total_amount' => 100300.00,
                'hsn_code' => '84137010',
                'remark' => null,
                'status' => 'New',
                'created_at' => '2026-05-22 07:21:15',
                'updated_at' => '2026-05-22 07:21:15',
            ],
        ]);

        // =========================
        // Enquiry: ENQ2627-000002
        // =========================
        $enquiryId = DB::table('enquiries')->insertGetId([
            'enq_no' => 'ENQ2627-000002',
            'enq_date' => '2026-05-22',
            'dealer_id' => 2,
            'enquiry_created_by' => 2,
            'dealer_mobile' => '9000000001',
            'dealer_email' => 'balajisolar@gmail.com',
            'dealer_state' => 'Chhattisgarh',
            'dealer_city' => 'Durg',
            'user_id' => 1,
            'source' => 'App',
            'priority' => 'Medium',
            'grand_total_amount' => 494208.00,
            'remarks' => null,
            'last_followup_date' => null,
            'next_followup_date' => null,
            'enquiry_name' => 'Submersible Pump Project Durg',
            'enquiry_description' => null,
            'status' => 'New',
            'created_at' => '2026-05-22 07:22:03',
            'updated_at' => '2026-05-22 07:22:03',
        ]);

        DB::table('enquiry_items')->insert([
            [
                'enquiry_id' => $enquiryId,
                'ref_id' => 1,
                'type' => 'item',
                'item_name' => '0.5 Hp Submersible Pumpset',
                'category_capacity' => 'Submersible Pump',
                'qty' => 1.00,
                'unit' => 'Nos',
                'price' => 155521.66,
                'rate' => 155521.66,
                'quote_price' => 155521.66,
                'total_amount' => 183515.56,
                'hsn_code' => '84137010',
                'remark' => null,
                'status' => 'New',
                'created_at' => '2026-05-22 07:22:03',
                'updated_at' => '2026-05-22 07:22:03',
            ],
            [
                'enquiry_id' => $enquiryId,
                'ref_id' => 779,
                'type' => 'item',
                'item_name' => '1 Hp Solar Controller',
                'category_capacity' => 'Solar Controller',
                'qty' => 2.00,
                'unit' => 'Nos',
                'price' => 131649.36,
                'rate' => 131649.36,
                'quote_price' => 263298.72,
                'total_amount' => 310692.49,
                'hsn_code' => '85437092',
                'remark' => null,
                'status' => 'New',
                'created_at' => '2026-05-22 07:22:03',
                'updated_at' => '2026-05-22 07:22:03',
            ],
        ]);

        // =========================
        // Enquiry: ENQ2627-000003
        // =========================
        $enquiryId = DB::table('enquiries')->insertGetId([
            'enq_no' => 'ENQ2627-000003',
            'enq_date' => '2026-05-22',
            'dealer_id' => 4,
            'enquiry_created_by' => 4,
            'dealer_mobile' => '9000000003',
            'dealer_email' => 'devendra@gmail.com',
            'dealer_state' => 'Chhattisgarh',
            'dealer_city' => 'Bilaspur',
            'user_id' => 1,
            'source' => 'WA',
            'priority' => 'High',
            'grand_total_amount' => 423023.00,
            'remarks' => null,
            'last_followup_date' => null,
            'next_followup_date' => null,
            'enquiry_name' => 'Agricultural Pump Setup Bilaspur',
            'enquiry_description' => null,
            'status' => 'New',
            'created_at' => '2026-05-22 07:22:50',
            'updated_at' => '2026-05-22 07:22:50',
        ]);

        DB::table('enquiry_items')->insert([
            [
                'enquiry_id' => $enquiryId,
                'ref_id' => 2,
                'type' => 'item',
                'item_name' => '0.75 Hp Submersible Pumpset',
                'category_capacity' => 'Submersible Pump',
                'qty' => 2.00,
                'unit' => 'Nos',
                'price' => 161567.04,
                'rate' => 161567.04,
                'quote_price' => 323134.08,
                'total_amount' => 381298.21,
                'hsn_code' => '84137010',
                'remark' => null,
                'status' => 'New',
                'created_at' => '2026-05-22 07:22:50',
                'updated_at' => '2026-05-22 07:22:50',
            ],
            [
                'enquiry_id' => $enquiryId,
                'ref_id' => 723,
                'type' => 'item',
                'item_name' => '1.0 HP Solar Pump with Controller',
                'category_capacity' => 'Solar Pump',
                'qty' => 1.00,
                'unit' => 'Set',
                'price' => 35360.00,
                'rate' => 35360.00,
                'quote_price' => 35360.00,
                'total_amount' => 41724.80,
                'hsn_code' => '7326',
                'remark' => null,
                'status' => 'New',
                'created_at' => '2026-05-22 07:22:50',
                'updated_at' => '2026-05-22 07:22:50',
            ],
        ]);

    }
}
