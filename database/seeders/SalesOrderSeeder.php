<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalesOrderSeeder extends Seeder
{
    public function run(): void
    {
        // Clean up existing seeded sales orders to prevent duplicate entry errors
        $soNumbers = [];
        for ($i = 1; $i <= 5; $i++) {
            $soNumbers[] = 'SO-2627-000' . $i;
        }
        $existingSos = DB::table('sales_orders')->whereIn('sales_order_number', $soNumbers)->get();
        if ($existingSos->isNotEmpty()) {
            $existingIds = $existingSos->pluck('id')->toArray();
            DB::table('sales_order_items')->whereIn('so_id', $existingIds)->delete();
            DB::table('sales_order_payments')->whereIn('so_id', $existingIds)->delete();
            DB::table('sales_orders')->whereIn('id', $existingIds)->delete();
        }

        $quotations = DB::table('quotations')->limit(5)->get();

        foreach ($quotations as $index => $quotation) {

            // 🔹 Generate SO Number
            $soNumber = 'SO-2627-000'.($index + 1);

            // 🔹 Get quotation items
            $quotationItems = DB::table('quotation_items')
                ->where('quotation_id', $quotation->id)
                ->get();

            // 🔹 Create Sales Order
            $soId = DB::table('sales_orders')->insertGetId([
                'sales_order_number' => $soNumber,
                'quotation_id' => $quotation->id,
                'enquiry_id' => $quotation->enquiry_id,
                'dealer_id' => $quotation->dealer_id,
                'source' => 'Quotation',

                'sales_order_date' => Carbon::now(),
                'delivery_date' => Carbon::now()->addDays(rand(3, 10)),

                'total_sub' => 0,
                'taxable_amount' => 0,
                'total_gst_percent' => $quotation->total_gst_percent,
                'gst_tax_amount' => 0,
                'grand_total_amount' => 0,

                'total_items' => 0,
                'total_kits' => 0,

                'cgst_amount' => 0,
                'sgst_amount' => 0,
                'igst_amount' => 0,

                'buyer_name' => $quotation->buyer_name,
                'buyer_mobile' => $quotation->buyer_mobile,

                'status' => 'Approved',

                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $subTotal = 0;
            $totalItems = 0;
            $totalKits = 0;
            $itemsData = [];

            foreach ($quotationItems as $item) {

                // 🔥 Slight variation in price (realistic case)
                $newPrice = $item->quote_price + rand(-500, 500);
                $amount = $newPrice * $item->qty;

                $itemsData[] = [
                    'so_id' => $soId,
                    'quotation_item_id' => $item->id,
                    'type' => $item->type,
                    'item_name' => $item->item_name,
                    'ref_id' => $item->ref_id,
                    'hsn_code' => $item->hsn_code,
                    'price' => $item->price,
                    'qty' => $item->qty,
                    'unit' => $item->unit,
                    'quote_price' => $newPrice,
                    'sub_total' => $amount,
                    'gst_percent' => $item->gst_percent,
                    'total_amount' => $amount,
                    'remarks_item' => $item->remarks_item,
                    'category_capacity' => $item->category_capacity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $subTotal += $amount;

                if ($item->type === 'item') {
                    $totalItems++;
                } else {
                    $totalKits++;
                }
            }

            // 🔹 Insert SO Items
            DB::table('sales_order_items')->insert($itemsData);

            // 🔹 GST Calculation
            $gstPercent = $quotation->total_gst_percent;
            $gstAmount = round(($subTotal * $gstPercent) / 100, 2);
            $grandTotal = round($subTotal + $gstAmount);

            $cgst = $gstPercent > 0 ? round($gstAmount / 2, 2) : 0;
            $sgst = $gstPercent > 0 ? round($gstAmount / 2, 2) : 0;

            // 🔹 Update Sales Order totals
            DB::table('sales_orders')->where('id', $soId)->update([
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

            // Update corresponding Quotation and Enquiry status to 'Won' because Sales Order is Approved
            DB::table('quotations')->where('id', $quotation->id)->update(['status' => 'Won']);
            DB::table('enquiries')->where('id', $quotation->enquiry_id)->update(['status' => 'Won']);

            // 🔹 Payment Terms (ensure total ≈ 100)
            $advance = rand(20, 50);
            $remaining = 100 - $advance;

            DB::table('sales_order_payments')->insert([
                [
                    'so_id' => $soId,
                    'payment_type' => 'advance',
                    'percentage' => $advance,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'so_id' => $soId,
                    'payment_type' => 'after_pi',
                    'percentage' => $remaining,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
