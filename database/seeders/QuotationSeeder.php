<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QuotationSeeder extends Seeder
{
    public function run(): void
    {
        // Delete existing seeded quotations to prevent duplicate entry errors
        $quotationNos = [];
        for ($i = 1; $i <= 5; $i++) {
            $quotationNos[] = 'PI2627-00000' . $i;
        }
        $existingQuotations = DB::table('quotations')->whereIn('quotation_no', $quotationNos)->get();
        if ($existingQuotations->isNotEmpty()) {
            $existingIds = $existingQuotations->pluck('id')->toArray();
            DB::table('quotation_items')->whereIn('quotation_id', $existingIds)->delete();
            DB::table('quotation_payments')->whereIn('quotation_id', $existingIds)->delete();
            DB::table('quotations')->whereIn('id', $existingIds)->delete();
        }

        // Fetch enquiries seeded from EnquirySeeder
        $enquiries = DB::table('enquiries')->get();

        foreach ($enquiries as $index => $enquiry) {

            // Generate quotation number
            $quotationNo = 'PI2627-00000' . ($index + 1);

            // Random GST %
            $gstPercent = collect([0, 5, 12, 18])->random();

            // Create quotation
            $quotationId = DB::table('quotations')->insertGetId([
                'quotation_no' => $quotationNo,
                'quotation_date' => Carbon::now(),
                'dealer_id' => $enquiry->dealer_id,
                'enquiry_id' => $enquiry->id,
                'status' => 'Approved',

                'dispatch_godown' => 1,
                'buyer_name' => 'Solar Client ' . ($index + 1),
                'buyer_mobile' => '900000000' . ($index + 1),

                'delivery_note_date' => Carbon::now(),
                'declaration' => 'We declare that this invoice shows the actual price of goods.',

                'total_sub' => 0,
                'taxable_amount' => 0,
                'total_gst_percent' => $gstPercent,
                'gst_tax_amount' => 0,
                'grand_total_amount' => 0,

                'total_items' => 0,
                'total_kits' => 0,

                'cgst_amount' => 0,
                'sgst_amount' => 0,
                'igst_amount' => 0,

                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Fetch items from the corresponding enquiry
            $enquiryItems = DB::table('enquiry_items')->where('enquiry_id', $enquiry->id)->get();

            $items = [];
            $subTotal = 0;
            $totalItems = 0;
            $totalKits = 0;

            foreach ($enquiryItems as $enqItem) {
                // Keep the rate/quote_price from enquiry
                $rate = $enqItem->quote_price > 0 ? $enqItem->quote_price : $enqItem->price;
                if ($rate <= 0) {
                    $rate = 10000; // fallback if zero
                }
                
                $qty = $enqItem->qty;
                $amount = $qty * $rate;

                $items[] = [
                    'quotation_id' => $quotationId,
                    'type' => $enqItem->type,
                    'item_name' => $enqItem->item_name,
                    'ref_id' => $enqItem->ref_id,
                    'hsn_code' => $enqItem->hsn_code,
                    'price' => $enqItem->price > 0 ? $enqItem->price : $rate,
                    'qty' => $qty,
                    'unit' => $enqItem->unit ?? 'Nos',
                    'quote_price' => $rate,
                    'sub_total' => $amount,
                    'gst_percent' => $gstPercent,
                    'total_amount' => $amount,
                    'category_capacity' => $enqItem->category_capacity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $subTotal += $amount;
                if ($enqItem->type === 'item') {
                    $totalItems++;
                } else {
                    $totalKits++;
                }
            }

            // Insert items
            if (!empty($items)) {
                DB::table('quotation_items')->insert($items);
            }

            // GST Calculation
            $gstAmount = round(($subTotal * $gstPercent) / 100, 2);
            $grandTotal = round($subTotal + $gstAmount);

            // Split CGST/SGST (if needed)
            $cgst = $gstPercent > 0 ? round($gstAmount / 2, 2) : 0;
            $sgst = $gstPercent > 0 ? round($gstAmount / 2, 2) : 0;

            // Update quotation totals
            DB::table('quotations')->where('id', $quotationId)->update([
                'total_sub' => $subTotal,
                'taxable_amount' => $subTotal,
                'gst_tax_amount' => $gstAmount,
                'grand_total_amount' => $grandTotal,

                'total_items' => $totalItems,
                'total_kits' => $totalKits,

                'cgst_amount' => $cgst,
                'sgst_amount' => $sgst,
                'cgst_cgst_percent' => $gstPercent > 0 ? $gstPercent / 2 : 0,
                'sgst_sgst_percent' => $gstPercent > 0 ? $gstPercent / 2 : 0,

                'updated_at' => now(),
            ]);

            // Update corresponding Enquiry status to 'Quoted'
            DB::table('enquiries')->where('id', $enquiry->id)->update(['status' => 'Quoted']);

            // Payment Terms (Random Split)
            DB::table('quotation_payments')->insert([
                [
                    'quotation_id' => $quotationId,
                    'payment_type' => 'advance',
                    'percentage' => 50,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'quotation_id' => $quotationId,
                    'payment_type' => 'after_delivery',
                    'percentage' => 50,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }
    }
}