<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\Enquiry;
use App\Models\Quotation;
use App\Models\SalesOrder;
use App\Models\DealerSalesOrderPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DealerDashboardApiController extends Controller
{
    /**
     * Retrieve dashboard summary statistics for the authenticated dealer.
     */
    public function summary(Request $request)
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

            // ── ENQUIRIES STATISTICS ──
            $totalEnquiries = Enquiry::where('dealer_id', $dealer->id)->count();
            $newEnquiries = Enquiry::where('dealer_id', $dealer->id)
                ->whereIn('status', ['New', 'Pending'])
                ->count();
            // Converted means a quotation has been generated for this enquiry
            $convertedEnquiries = Enquiry::where('dealer_id', $dealer->id)
                ->has('quotation')
                ->count();
            $wonEnquiries = Enquiry::where('dealer_id', $dealer->id)
                ->where('status', 'Won')
                ->count();

            // ── QUOTATIONS STATISTICS ──
            $totalQuotations = Quotation::where('dealer_id', $dealer->id)->count();
            $pendingQuotations = Quotation::where('dealer_id', $dealer->id)
                ->where('status', 'Pending')
                ->count();
            $approvedQuotations = Quotation::where('dealer_id', $dealer->id)
                ->where('status', 'Approved')
                ->count();

            // ── SALES ORDERS STATISTICS ──
            $totalSalesOrders = SalesOrder::where('dealer_id', $dealer->id)->count();
            $pendingSalesOrders = SalesOrder::where('dealer_id', $dealer->id)
                ->where('status', 'Pending')
                ->count();
            $approvedSalesOrders = SalesOrder::where('dealer_id', $dealer->id)
                ->where('status', 'Approved')
                ->count();

            // ── PAYMENTS & FINANCIALS ──
            $totalPaymentsCount = DealerSalesOrderPayment::where('dealer_id', $dealer->id)->count();
            
            // Total amount of orders approved/confirmed
            $totalOrderAmount = SalesOrder::where('dealer_id', $dealer->id)
                ->where('status', '!=', 'Pending')
                ->sum('grand_total_amount');

            // Total amount paid till date
            $totalPaidAmount = DealerSalesOrderPayment::where('dealer_id', $dealer->id)
                ->sum('payment_amount');

            $pendingBalance = max(0, $totalOrderAmount - $totalPaidAmount);

            return response()->json([
                'status'  => true,
                'message' => 'Dealer dashboard summary retrieved successfully.',
                'data'    => [
                    'dealer' => [
                        'id'   => $dealer->id,
                        'name' => $dealer->name,
                    ],
                    'enquiries' => [
                        'total'     => $totalEnquiries,
                        'new'       => $newEnquiries,
                        'converted' => $convertedEnquiries, // Quotation created
                        'won'       => $wonEnquiries,       // Deal closed/Won
                    ],
                    'quotations' => [
                        'total'    => $totalQuotations,
                        'pending'  => $pendingQuotations,
                        'approved' => $approvedQuotations,
                    ],
                    'sales_orders' => [
                        'total'    => $totalSalesOrders,
                        'pending'  => $pendingSalesOrders,
                        'approved' => $approvedSalesOrders,
                    ],
                    'payments' => [
                        'total_count' => $totalPaymentsCount,
                    ],
                    'financials' => [
                        'total_order_amount' => round($totalOrderAmount, 2),
                        'total_paid_amount'  => round($totalPaidAmount, 2),
                        'pending_balance'   => round($pendingBalance, 2),
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Dashboard Summary API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to retrieve dashboard summary statistics.',
            ], 500);
        }
    }
}
