<?php

namespace App\Http\Controllers\Dealer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\Enquiry;
use App\Models\Quotation;
use App\Models\SalesOrder;
use App\Models\Dealer;
use App\Models\DealerSalesOrderPayment;
use App\Models\ItemStore;
use App\Models\Dispatch;
use App\Models\DealerBom;

class DealerDashboardController extends Controller
{

        public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:Tab-Dealer');
    }

    public function index(Request $request)
    {
        // Pehle check karein agar dashboard permission nahi hai, toh first permitted route par bhej dein
        if (!auth()->user()->can('DealerDashboard-Dashboard')) {
            return app(\App\Http\Controllers\LoginController::class)->permissionRedirect(auth()->user(), 'dealer');
        }
        
        // ... baki index method ka code ...

        $user = auth()->user();
        $dealer = Dealer::where('user_id', $user->id)->first();
        $dealer_id = $dealer ? $dealer->id : null;

        $time_span = $request->input('time_span', 'today');
        $today = now()->toDateString();

        if ($time_span === 'today') {
            $from_date = $today;
            $to_date = $today;
        } elseif ($time_span === 'week') {
            $from_date = now()->startOfWeek(\Carbon\Carbon::MONDAY)->toDateString();
            $to_date = now()->endOfWeek(\Carbon\Carbon::SUNDAY)->toDateString();
            if ($to_date > $today) {
                $to_date = $today;
            }
        } elseif ($time_span === 'month') {
            $from_date = now()->startOfMonth()->toDateString();
            $to_date = now()->endOfMonth()->toDateString();
            if ($to_date > $today) {
                $to_date = $today;
            }
        } else {
            // custom
            $from_date = $request->input('from_date');
            $to_date = $request->input('to_date');
            if ($to_date && $to_date > $today) {
                $to_date = $today;
            }
        }

        $total_enquiries = Enquiry::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('enq_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('enq_date', '<=', $to_date);
        })
        ->count();

        $total_quotations = Quotation::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('quotation_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('quotation_date', '<=', $to_date);
        })
        ->count();

        $total_sales_order = SalesOrder::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('sales_order_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('sales_order_date', '<=', $to_date);
        })
        ->count();

        $payment_collected = DealerSalesOrderPayment::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('payment_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('payment_date', '<=', $to_date);
        })
        ->sum('payment_amount');

        $total_stock = ItemStore::sum('available_qty');

        $total_dispatch = Dispatch::whereHas('sale_order', function($query) use ($dealer_id) {
            if ($dealer_id) {
                $query->where('dealer_id', $dealer_id);
            }
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('dispatch_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('dispatch_date', '<=', $to_date);
        })
        ->count();

        $total_boms = DealerBom::when($dealer_id, function($query) use ($dealer_id) {
            return $query->whereHas('salesOrder', function($q) use ($dealer_id) {
                $q->where('dealer_id', $dealer_id);
            });
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('created_at', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('created_at', '<=', $to_date);
        })
        ->count();

        // Enquiries
        $enquiries_new_q = Enquiry::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('enq_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('enq_date', '<=', $to_date);
        })
        ->whereIn('status', ['New', 'Pending']);
        $enquiries_new_count = $enquiries_new_q->count();
        $enquiries_new = $enquiries_new_q->with('dealer')->orderBy('id', 'desc')->take(3)->get();

        $enquiries_quoted_q = Enquiry::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('enq_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('enq_date', '<=', $to_date);
        })
        ->whereIn('status', ['Quoted', 'Follow-up']);
        $enquiries_quoted_count = $enquiries_quoted_q->count();
        $enquiries_quoted = $enquiries_quoted_q->with('dealer')->orderBy('id', 'desc')->take(3)->get();

        $enquiries_won_q = Enquiry::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('enq_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('enq_date', '<=', $to_date);
        })
        ->where('status', 'Won');
        $enquiries_won_count = $enquiries_won_q->count();
        $enquiries_won = $enquiries_won_q->with('dealer')->orderBy('id', 'desc')->take(3)->get();

        // Quotations
        $quotations_pending_q = Quotation::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('quotation_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('quotation_date', '<=', $to_date);
        })
        ->where('status', 'Pending');
        $quotations_pending_count = $quotations_pending_q->count();
        $quotations_pending = $quotations_pending_q->with('dealer')->orderBy('id', 'desc')->take(3)->get();

        $quotations_approved_q = Quotation::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('quotation_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('quotation_date', '<=', $to_date);
        })
        ->where('status', 'Won');
        $quotations_approved_count = $quotations_approved_q->count();
        $quotations_approved = $quotations_approved_q->with('dealer')->orderBy('id', 'desc')->take(3)->get();

        $quotations_rejected_q = Quotation::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('quotation_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('quotation_date', '<=', $to_date);
        })
        ->where('status', 'Rejected');
        $quotations_rejected_count = $quotations_rejected_q->count();
        $quotations_rejected = $quotations_rejected_q->with('dealer')->orderBy('id', 'desc')->take(3)->get();

        // Sales Orders
        $orders_new_q = SalesOrder::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('sales_order_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('sales_order_date', '<=', $to_date);
        })
        ->where('status', 'Pending');
        $orders_new_count = $orders_new_q->count();
        $orders_new = $orders_new_q->with('quotation.dealer')->orderBy('id', 'desc')->take(3)->get();

        $orders_approved_q = SalesOrder::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('sales_order_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('sales_order_date', '<=', $to_date);
        })
        ->where('status', 'Approved');
        $orders_approved_count = $orders_approved_q->count();
        $orders_approved = $orders_approved_q->with('quotation.dealer')->orderBy('id', 'desc')->take(3)->get();

        $orders_ready_q = SalesOrder::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('sales_order_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('sales_order_date', '<=', $to_date);
         })
        ->whereIn('status', ['Ready', 'Dispatch Ready']);
        $orders_ready_count = $orders_ready_q->count();
        $orders_ready = $orders_ready_q->with('quotation.dealer')->orderBy('id', 'desc')->take(3)->get();

        // Payments Unpaid
        $payments_unpaid_q = SalesOrder::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('sales_order_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('sales_order_date', '<=', $to_date);
        })
        ->where('status', '!=', 'Pending')
        ->select('sales_orders.*')
        ->selectSub(function($query) {
            $query->from('dealer_sales_order_payments')
                ->whereColumn('sales_order_id', 'sales_orders.id')
                ->selectRaw('COALESCE(SUM(payment_amount), 0)');
        }, 'paid_amount')
        ->whereRaw('(SELECT COALESCE(SUM(payment_amount), 0) FROM dealer_sales_order_payments WHERE dealer_sales_order_payments.sales_order_id = sales_orders.id) < sales_orders.grand_total_amount');

        $payments_unpaid_count = $payments_unpaid_q->count();
        $payments_unpaid = $payments_unpaid_q->with('quotation.dealer')->orderBy('id', 'desc')->take(3)->get();

        // Payments Paid
        $payments_paid_q = SalesOrder::when($dealer_id, function($query) use ($dealer_id) {
            return $query->where('dealer_id', $dealer_id);
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('sales_order_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('sales_order_date', '<=', $to_date);
        })
        ->where('status', '!=', 'Pending')
        ->select('sales_orders.*')
        ->selectSub(function($query) {
            $query->from('dealer_sales_order_payments')
                ->whereColumn('sales_order_id', 'sales_orders.id')
                ->selectRaw('COALESCE(SUM(payment_amount), 0)');
        }, 'paid_amount')
        ->whereRaw('(SELECT COALESCE(SUM(payment_amount), 0) FROM dealer_sales_order_payments WHERE dealer_sales_order_payments.sales_order_id = sales_orders.id) >= sales_orders.grand_total_amount');

        $payments_paid_count = $payments_paid_q->count();
        $payments_paid = $payments_paid_q->with('quotation.dealer')->orderBy('id', 'desc')->take(3)->get();

        // Dispatched List
        $dispatches_list_q = Dispatch::whereHas('sale_order', function($query) use ($dealer_id) {
            if ($dealer_id) {
                $query->where('dealer_id', $dealer_id);
            }
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('dispatch_date', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('dispatch_date', '<=', $to_date);
        });

        $dispatches_list_count = $dispatches_list_q->count();
        $dispatches_list = $dispatches_list_q->with(['sale_order.quotation.dealer', 'user'])->orderBy('id', 'desc')->take(9)->get();

        // BOM List
        $boms_list_q = DealerBom::when($dealer_id, function($query) use ($dealer_id) {
            return $query->whereHas('salesOrder', function($q) use ($dealer_id) {
                $q->where('dealer_id', $dealer_id);
            });
        })
        ->when($from_date, function($query) use ($from_date) {
            return $query->whereDate('created_at', '>=', $from_date);
        })
        ->when($to_date, function($query) use ($to_date) {
            return $query->whereDate('created_at', '<=', $to_date);
        });

        $boms_list_count = $boms_list_q->count();
        $boms_list = $boms_list_q->with(['salesOrder.dealer', 'creator', 'items'])->orderBy('id', 'desc')->take(9)->get();

        $company_setting = CompanySetting::first();

        return view('dealer_dashboard.index', compact(
            'total_enquiries',
            'total_quotations',
            'total_sales_order',
            'payment_collected',
            'total_stock',
            'total_dispatch',
            'total_boms',
            'company_setting',
            'enquiries_new',
            'enquiries_new_count',
            'enquiries_quoted',
            'enquiries_quoted_count',
            'enquiries_won',
            'enquiries_won_count',
            'quotations_pending',
            'quotations_pending_count',
            'quotations_approved',
            'quotations_approved_count',
            'quotations_rejected',
            'quotations_rejected_count',
            'orders_new',
            'orders_new_count',
            'orders_approved',
            'orders_approved_count',
            'orders_ready',
            'orders_ready_count',
            'payments_unpaid',
            'payments_unpaid_count',
            'payments_paid',
            'payments_paid_count',
            'dispatches_list',
            'dispatches_list_count',
            'boms_list',
            'boms_list_count',
            'from_date',
            'to_date',
            'time_span'
        ));
    }
}

