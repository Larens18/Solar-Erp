<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\SalesOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DealerSalesOrderApiController extends Controller
{
    /**
     * Display a listing of sales orders for the authenticated dealer.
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

            // Fetch sales orders with loaded counts or relationships if required
            $salesOrders = SalesOrder::where('dealer_id', $dealer->id)
                ->orderByDesc('id')
                ->get();

            return response()->json([
                'status'  => true,
                'message' => 'Sales orders retrieved successfully.',
                'data'    => $salesOrders,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Sales Order List API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to retrieve sales orders.',
            ], 500);
        }
    }

    /**
     * Display the specified sales order for the authenticated dealer.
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

            // Fetch specific sales order and verify it belongs to this dealer
            $salesOrder = SalesOrder::with([
                'items', 
                'payments', 
                'attachments', 
                'quotation.enquiry', 
                'dealer_payment.creator'
            ])
            ->where('dealer_id', $dealer->id)
            ->where('id', $id)
            ->first();

            if (!$salesOrder) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Sales order not found or does not belong to you.',
                ], 404);
            }

            // No need to append item_name because it is a physical database column

            return response()->json([
                'status'  => true,
                'message' => 'Sales order details retrieved successfully.',
                'data'    => $salesOrder,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Sales Order Show API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to retrieve sales order details.',
            ], 500);
        }
    }
}
