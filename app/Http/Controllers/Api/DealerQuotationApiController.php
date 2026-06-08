<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\Enquiry;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\SalesOrder;
use App\Models\SalesOrderItems;
use App\Helpers\SalesOrderHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DealerQuotationApiController extends Controller
{
    /**
     * Display a listing of quotations for the authenticated dealer.
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            // Fetch associated dealer
            $dealer = Dealer::where('user_id', $user->id)->first();

            if (!$dealer) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Dealer profile not found for this user.',
                ], 404);
            }

            // Fetch quotations with loaded relationships
            $quotations = Quotation::with(['items', 'payments', 'attachments', 'enquiry'])
                ->where('dealer_id', $dealer->id)
                ->orderByDesc('id')
                ->get();

            // No need to append item_name because it is a physical column in the database table

            return response()->json([
                'status'  => true,
                'message' => 'Quotations retrieved successfully.',
                'data'    => $quotations,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Quotation List API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to retrieve quotations.',
            ], 500);
        }
    }

    /**
     * Display the specified quotation for the authenticated dealer.
     */
    public function show(Request $request, $id)
    {
        try {
            $user = $request->user();

            // Fetch associated dealer
            $dealer = Dealer::where('user_id', $user->id)->first();

            if (!$dealer) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Dealer profile not found for this user.',
                ], 404);
            }

            // Fetch specific quotation and verify it belongs to this dealer
            $quotation = Quotation::with(['items', 'payments', 'attachments', 'enquiry'])
                ->where('dealer_id', $dealer->id)
                ->where('id', $id)
                ->first();

            if (!$quotation) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Quotation not found or does not belong to you.',
                ], 404);
            }

            // No need to append item_name since it is a physical database column

            return response()->json([
                'status'  => true,
                'message' => 'Quotation details retrieved successfully.',
                'data'    => $quotation,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Quotation Show API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to retrieve quotation details.',
            ], 500);
        }
    }

    /**
     * Approve or Reject a specific quotation.
     * If approved, automatically creates a fully-approved Sales Order.
     */
    public function action(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'action' => ['required', 'string', 'in:approve,reject'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $user = $request->user();

            // Fetch associated dealer
            $dealer = Dealer::where('user_id', $user->id)->first();

            if (!$dealer) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Dealer profile not found for this user.',
                ], 404);
            }

            // Fetch specific quotation
            $quotation = Quotation::with('items')
                ->where('dealer_id', $dealer->id)
                ->where('id', $id)
                ->first();

            if (!$quotation) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Quotation not found or does not belong to you.',
                ], 404);
            }

            $action = $request->action;

            // 1. First check if quotation is already approved (Won)
            if ($quotation->status === 'Won') {
                return response()->json([
                    'status'  => false,
                    'message' => 'This quotation has already been approved and cannot be modified.',
                ], 422);
            }

            if ($action === 'reject') {
                $quotation->status = 'Rejected';
                $quotation->save();

                return response()->json([
                    'status'  => true,
                    'message' => 'Quotation rejected successfully.',
                    'data'    => $quotation
                ], 200);
            }

            // ACTION IS 'approve' -> Generate Sales Order!
            // 2. Then check if Sales Order already exists for this quotation/enquiry
            if ($quotation->enquiry_id) {
                $existingSO = SalesOrder::where('enquiry_id', $quotation->enquiry_id)->exists();
                if ($existingSO) {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Sales Order already exists for this quotation.',
                    ], 422);
                }
            }

            $salesOrder = null;

            DB::transaction(function () use ($quotation, $dealer, &$salesOrder) {
                // Generate a sequential Sales Order Number
                $salesOrderNumber = SalesOrderHelper::sales_order_number();

                // Create Sales Order copying details from Quotation
                $salesOrder = SalesOrder::create([
                    'sales_order_number' => $salesOrderNumber,
                    'quotation_id'       => $quotation->id,
                    'enquiry_id'         => $quotation->enquiry_id,
                    'dealer_id'          => $quotation->dealer_id,
                    'source'             => 'App',
                    'sales_order_date'   => now()->format('Y-m-d'),
                    'delivery_date'      => now()->addDays(7)->format('Y-m-d'), // standard default lead time of 7 days
                    'total_sub'          => $quotation->total_sub ?? 0,
                    'taxable_amount'     => $quotation->taxable_amount ?? 0,
                    'total_gst_percent'  => $quotation->total_gst_percent ?? 0,
                    'gst_tax_amount'     => $quotation->gst_tax_amount ?? 0,
                    'grand_total_amount' => $quotation->grand_total_amount ?? 0,
                    'total_items'        => $quotation->total_items ?? 0,
                    'total_kits'         => $quotation->total_kits ?? 0,
                    'cgst_amount'        => $quotation->cgst_amount ?? 0,
                    'sgst_amount'        => $quotation->sgst_amount ?? 0,
                    'igst_amount'        => $quotation->igst_amount ?? 0,
                    'cgst_cgst_percent'  => $quotation->cgst_cgst_percent ?? 0,
                    'sgst_sgst_percent'  => $quotation->sgst_sgst_percent ?? 0,
                    'igst_igst_percent'  => $quotation->igst_igst_percent ?? 0,

                    'consignee_name'       => $quotation->consignee_name,
                    'consignee_mobile'     => $quotation->consignee_mobile,
                    'consignee_gst'        => $quotation->consignee_gst,
                    'consignee_address'    => $quotation->consignee_address,
                    'consignee_pincode'    => $quotation->consignee_pincode,
                    'consignee_city'       => $quotation->consignee_city,
                    'consignee_state'      => $quotation->consignee_state,
                    'consignee_state_code' => $quotation->consignee_state_code,

                    'buyer_name'       => $quotation->buyer_name,
                    'buyer_mobile'     => $quotation->buyer_mobile,
                    'buyer_gst'        => $quotation->buyer_gst,
                    'buyer_address'    => $quotation->buyer_address,
                    'buyer_pincode'    => $quotation->buyer_pincode,
                    'buyer_city'       => $quotation->buyer_city,
                    'buyer_state'      => $quotation->buyer_state,
                    'buyer_state_code' => $quotation->buyer_state_code,
                    'place_of_supply'  => $quotation->place_of_supply,
                    'status' => 'Approved', // Auto Approved on app confirmation
                    'created_by' => $user->id,
                ]);

                // Copy all line items from QuotationItem to SalesOrderItems
                foreach ($quotation->items as $row) {
                    SalesOrderItems::create([
                        'so_id'             => $salesOrder->id,
                        'quotation_item_id' => $row->id,
                        'type'              => $row->type,
                        'ref_id'            => $row->ref_id,
                        'hsn_code'          => $row->hsn_code,
                        'price'             => $row->price ?? 0,
                        'qty'               => $row->qty ?? 0,
                        'unit'              => $row->unit,
                        'quote_price'       => $row->quote_price ?? 0,
                        'sub_total'         => $row->sub_total ?? 0,
                        'gst_percent'       => $row->gst_percent ?? 0,
                        'total_amount'      => $row->total_amount ?? 0,
                        'remarks_item'      => $row->remarks_item,
                        'category_capacity' => $row->category_capacity,
                    ]);
                }

                // Copy payment terms milestones if any
                if ($quotation->payments) {
                    foreach ($quotation->payments as $payment) {
                        $salesOrder->payments()->create([
                            'so_id'        => $salesOrder->id,
                            'payment_type' => $payment->payment_type,
                            'percentage'   => $payment->percentage,
                            'remark'       => $payment->remark,
                        ]);
                    }
                }

                // Update Quotation status to Won
                $quotation->status = 'Won';
                $quotation->save();

                // Update parent Enquiry status to Won
                if ($quotation->enquiry_id) {
                    Enquiry::where('id', $quotation->enquiry_id)->update(['status' => 'Won']);
                }
            });

            // Reload relationships on generated Sales Order for full context
            $salesOrder->load(['items', 'payments']);

            return response()->json([
                'status'  => true,
                'message' => 'Quotation approved and Sales Order generated successfully.',
                'data'    => [
                    'quotation_status' => 'Won',
                    'sales_order'      => $salesOrder
                ]
            ], 201);

        } catch (\Exception $e) {
            Log::error('Dealer Quotation Action API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to process quotation action.',
            ], 500);
        }
    }
}
