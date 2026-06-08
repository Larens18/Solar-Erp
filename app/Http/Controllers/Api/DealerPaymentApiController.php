<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\DealerSalesOrderPayment;
use App\Models\SalesOrder;
use App\Helpers\DealerPaymentHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class DealerPaymentApiController extends Controller
{
    /**
     * Display a listing of payments for the authenticated dealer.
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

            // Fetch payments
            $query = DealerSalesOrderPayment::with(['salesOrder', 'creator'])
                ->where('dealer_id', $dealer->id);

            if ($request->has('sales_order_id')) {
                $query->where('sales_order_id', $request->query('sales_order_id'));
            }

            $payments = $query->orderByDesc('id')->get();

            return response()->json([
                'status'  => true,
                'message' => 'Payments retrieved successfully.',
                'data'    => $payments,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Payment List API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to retrieve payments.',
            ], 500);
        }
    }

    /**
     * Display the specified payment detail.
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

            // Fetch specific payment and verify ownership
            $payment = DealerSalesOrderPayment::with(['dealer', 'salesOrder', 'creator'])
                ->where('dealer_id', $dealer->id)
                ->where('id', $id)
                ->first();

            if (!$payment) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Payment record not found or access denied.',
                ], 404);
            }

            return response()->json([
                'status'  => true,
                'message' => 'Payment details retrieved successfully.',
                'data'    => $payment,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Dealer Payment Show API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to retrieve payment details.',
            ], 500);
        }
    }

    /**
     * Store a newly created payment in storage.
     */
    public function store(Request $request)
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

            // Validation Rules
            $validator = Validator::make($request->all(), [
                'remark'                   => ['nullable', 'string'],
                'payments'                 => ['required', 'array', 'min:1'],
                'payments.*.sales_order_id'=> ['required', 'exists:sales_orders,id'],
                'payments.*.payment_date'  => ['required', 'date'],
                'payments.*.total_amount'  => ['required', 'numeric', 'min:0'],
                'payments.*.payment_amount'=> ['required', 'numeric', 'min:0.01'],
                'payments.*.payment_mode'  => ['required', 'string', 'max:100'],
                'payments.*.remark'        => ['nullable', 'string'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();
            $createdPayments = [];

            DB::transaction(function () use ($validated, $dealer, $user, &$createdPayments) {
                foreach ($validated['payments'] as $pay) {
                    $salesOrder = SalesOrder::find($pay['sales_order_id']);

                    // Verify ownership of Sales Order
                    if (!$salesOrder || $salesOrder->dealer_id !== $dealer->id) {
                        throw new \Exception("Sales Order #{$pay['sales_order_id']} is invalid or does not belong to you.");
                    }

                    // Calculate balance
                    $alreadyPaid = DealerSalesOrderPayment::where('sales_order_id', $salesOrder->id)
                        ->sum('payment_amount');

                    $balance = $salesOrder->grand_total_amount - $alreadyPaid;

                    if ($pay['payment_amount'] > $balance) {
                        throw new \Exception("Payment amount exceeds balance amount of " . number_format($balance, 2) . " for Sales Order #{$salesOrder->id}.");
                    }

                    $paymentNumber = DealerPaymentHelper::payment_number();

                    // Create Payment record
                    $payment = DealerSalesOrderPayment::create([
                        'payment_number' => $paymentNumber,
                        'dealer_id'      => $dealer->id,
                        'sales_order_id' => $pay['sales_order_id'],
                        'payment_date'   => $pay['payment_date'],
                        'remark'         => $validated['remark'] ?? null,
                        'total_amount'   => $pay['total_amount'],
                        'payment_amount' => $pay['payment_amount'],
                        'balance_amount' => $balance - $pay['payment_amount'],
                        'previous_paid_amount' => $alreadyPaid,
                        'payment_mode'   => $pay['payment_mode'],
                        'remark_item'    => $pay['remark'] ?? null,
                        'user_id'        => $user->id,
                    ]);

                    $createdPayments[] = $payment;
                }
            });

            return response()->json([
                'status'  => true,
                'message' => 'Dealer Sales Order Payments created successfully.',
                'data'    => $createdPayments,
            ], 201);

        } catch (\Exception $e) {
            Log::error('Dealer Payment Store API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage() ?: 'Failed to create payment records.',
            ], 400);
        }
    }

    /**
     * Display payments for a specific sales order.
     */
    public function salesOrderPayments(Request $request, $id)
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

            // Verify Sales Order belongs to this dealer
            $salesOrder = SalesOrder::where('dealer_id', $dealer->id)
                ->where('id', $id)
                ->first();

            if (!$salesOrder) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Sales Order not found or access denied.',
                ], 404);
            }

            // Fetch payments for this sales order
            $payments = DealerSalesOrderPayment::with(['salesOrder', 'creator'])
                ->where('dealer_id', $dealer->id)
                ->where('sales_order_id', $id)
                ->orderByDesc('id')
                ->get();

            return response()->json([
                'status'  => true,
                'message' => 'Sales Order payments retrieved successfully.',
                'data'    => $payments,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Sales Order Payments API Error: ' . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Failed to retrieve Sales Order payments.',
            ], 500);
        }
    }
}
