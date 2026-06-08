<?php

namespace App\Http\Controllers;

use App\Helpers\RetailPaymentHelper;
use App\Models\Dealer;
use App\Models\RetailContact;
use App\Models\RetailSalesOrderPaymentRecord;
use App\Models\RetailSalesOrder;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class RetailSalesOrderPaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-SalesOrder-Payment-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-SalesOrder-Payment-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-SalesOrder-Payment-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-SalesOrder-Payment-View', ['only' => ['show']]);
        $this->middleware('permission:Retail-SalesOrder-Payment-Delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = RetailSalesOrderPaymentRecord::with([
                'dealer',
                'contact',
                'salesOrder',
                'creator',
            ]);

            $timeSpan = $request->get('time_span', 'today');
                if ($timeSpan == 'today') {
                    $query->whereDate('payment_date', now()->toDateString());
                } elseif ($timeSpan == 'yesterday') {
                    $query->whereDate('payment_date', now()->subDay()->toDateString());
                } elseif ($timeSpan == 'week') {
                $query->whereBetween('payment_date', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($timeSpan == 'month') {
                $query->whereBetween('payment_date', [now()->startOfMonth(), now()->endOfMonth()]);
            }

            if ($request->has('from_date') && $request->filled('from_date')) {
                $query->whereDate('payment_date', '>=', $request->from_date);
            }
            if ($request->has('to_date') && $request->filled('to_date')) {
                $query->whereDate('payment_date', '<=', $request->to_date);
            }
            if ($request->has('so_number') && $request->filled('so_number')) {
                $query->whereHas('salesOrder', function($q) use ($request) {
                    $q->where('sales_order_number', 'like', '%' . $request->so_number . '%');
                });
            }
            if ($request->has('contact_id') && $request->filled('contact_id')) {
                $query->where('contact_id', $request->contact_id);
            }
            if ($request->has('payment_mode') && $request->filled('payment_mode')) {
                $query->where('payment_mode', $request->payment_mode);
            }
            if ($request->has('status') && $request->filled('status')) {
                if ($request->status === 'Paid') {
                    $query->where('balance_amount', '<=', 0);
                } elseif ($request->status === 'Partial') {
                    $query->where('balance_amount', '>', 0);
                }
            }
            if ($request->has('user_id') && $request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            $query->latest('id');

            if ($request->ajax()) {
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('payment_number', function ($row) {
                        return '<strong>' . $row->payment_number . '</strong>';
                    })
                    ->editColumn('payment_date', function ($row) {
                        return \Carbon\Carbon::parse($row->payment_date)->format('d-M-Y');
                    })
                    ->addColumn('contact_name', function ($row) {
                        return e($row->contact->full_name ?? $row->dealer->name ?? 'N/A');
                    })
                    ->addColumn('sales_order_number', function ($row) {
                        return $row->salesOrder->sales_order_number ?? 'N/A';
                    })
                    ->addColumn('sales_order_total', function ($row) {
                        return $row->salesOrder->grand_total_amount ?? 'N/A';
                    })
                    ->editColumn('payment_amount', function ($row) {
                        return  number_format($row->payment_amount, 2);
                    })
                    ->editColumn('previous_paid_amount', function ($row) {
                        return  number_format($row->previous_paid_amount ?? 0, 2);
                    })
                    ->editColumn('balance_amount', function ($row) {
                        return  number_format($row->balance_amount, 2);
                    })
                    ->editColumn('payment_mode', function ($row) {
                        return '<span class="badge bg-primary">' . $row->payment_mode . '</span>';
                    })
                    ->addColumn('status', function ($row) {
                        if ($row->balance_amount <= 0) {
                            return '<span class="badge bg-success">Paid</span>';
                        } else {
                            return '<span class="badge bg-warning text-dark">Partial</span>';
                        }
                    })
                    ->addColumn('created_by', function ($row) {
                        return $row->creator->name ?? 'Admin';
                    })
                    ->addColumn('action', function ($row) {
                        $isLatest = !RetailSalesOrderPaymentRecord::where('sales_order_id', $row->sales_order_id)
                            ->where('id', '>', $row->id)
                            ->exists();
                        return view('retail_sales_order_payments.actions', [
                            'payment' => $row,
                            'isLatest' => $isLatest
                        ])->render();
                    })
                    ->rawColumns(['payment_number', 'payment_mode', 'status', 'action'])
                    ->make(true);
            }

            $contacts = RetailContact::orderBy('first_name')->get();
            $sales_orders = RetailSalesOrder::select('sales_order_number')
                ->whereNotNull('sales_order_number')
                ->distinct()
                ->orderBy('sales_order_number', 'asc')
                ->get();
            $users = User::whereIn('id', Employee::pluck('user_id')->filter())
                ->with('roles')
                ->select('id', 'first_name', 'last_name')
                ->orderBy('first_name', 'asc')
                ->get();

            return view('retail_sales_order_payments.index', compact('contacts', 'sales_orders', 'users'));
        } catch (\Exception $e) {
            \Log::error("Payment Index Error: " . $e->getMessage());
            $contacts = RetailContact::orderBy('first_name')->get();
            $sales_orders = RetailSalesOrder::select('sales_order_number')
                ->whereNotNull('sales_order_number')
                ->distinct()
                ->orderBy('sales_order_number', 'asc')
                ->get();
            $users = User::whereIn('id', Employee::pluck('user_id')->filter())
                ->with('roles')
                ->select('id', 'first_name', 'last_name')
                ->orderBy('first_name', 'asc')
                ->get();
            return view('retail_sales_order_payments.index', compact('contacts', 'sales_orders', 'users'))->with('error', 'Could not load payments.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $contacts = RetailContact::orderBy('first_name')->get();

        $sales_order = RetailSalesOrder::where('status', '!=', 'Pending')->get();

        return view(
            'retail_sales_order_payments.create',
            compact('contacts', 'sales_order')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        foreach ($request->payment as $pay) {

            // Sales Order Find
            $salesOrder = RetailSalesOrder::find($pay['sales_order_id']);

            if (! $salesOrder) {
                continue;
            }

            // Already Paid
            $alreadyPaid = RetailSalesOrderPaymentRecord::where(
                'sales_order_id',
                $pay['sales_order_id']
            )->sum('payment_amount');

            // Balance
            $balance = $salesOrder->grand_total_amount - $alreadyPaid;

            // Validation
            if ($pay['payment_amount'] > $balance) {

                return back()->with(
                    'error',
                    'Payment amount exceeds balance amount.'
                );
            }
            $paymentNumber = RetailPaymentHelper::payment_number();
            // Save Payment
            RetailSalesOrderPaymentRecord::create([

                'payment_number' => $paymentNumber,
                'contact_id' => $request->contact_id,

                'sales_order_id' => $pay['sales_order_id'],

                'payment_date' => $pay['payment_date'],

                'remark' => $request->remark,

                'total_amount' => $pay['total_amount'],

                'payment_amount' => $pay['payment_amount'],
                'balance_amount' => $balance - $pay['payment_amount'],
                'previous_paid_amount' => $alreadyPaid,

                'payment_mode' => $pay['payment_mode'],

                'remark_item' => $pay['remark'] ?? null,
                'user_id' => Auth::id(),

            ]);
        }

        return redirect()
            ->route('retail.sales-payment.index')
            ->with(
                'success',
                'Retail Sales Order Payment Created Successfully'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $payment = RetailSalesOrderPaymentRecord::with([
            'dealer',
            'salesOrder',
            'creator',
        ])->findOrFail($id);

        return view(
            'retail_sales_order_payments.show',
            compact('payment')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $payment = RetailSalesOrderPaymentRecord::findOrFail($id);

        $isLatest = !RetailSalesOrderPaymentRecord::where('sales_order_id', $payment->sales_order_id)
            ->where('id', '>', $payment->id)
            ->exists();

        if (!$isLatest) {
            return redirect()->route('retail.sales-payment.index')
                ->with('error', 'Only the latest payment of a Sales Order can be edited.');
        }

        $contacts = RetailContact::orderBy('first_name')->get();

        $sales_order = RetailSalesOrder::where(
            'status',
            '!=',
            'Pending'
        )->get();

        return view(
            'retail_sales_order_payments.edit',
            compact(
                'payment',
                'contacts',
                'sales_order'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'payment_date' => 'required',
            'payment.0.sales_order_id' => 'required',
            'payment.0.payment_amount' => 'required|numeric|min:1',
            'payment.0.payment_mode' => 'required',
        ]);

        DB::beginTransaction();

        try {

            $payment = RetailSalesOrderPaymentRecord::findOrFail($id);

            $isLatest = !RetailSalesOrderPaymentRecord::where('sales_order_id', $payment->sales_order_id)
                ->where('id', '>', $payment->id)
                ->exists();

            if (!$isLatest) {
                return redirect()->route('retail.sales-payment.index')
                    ->with('error', 'Only the latest payment of a Sales Order can be updated.');
            }

            $pay = $request->payment[0];

            // SALES ORDER
            $salesOrder = RetailSalesOrder::find(
                $pay['sales_order_id']
            );

            if (! $salesOrder) {

                return back()->with(
                    'error',
                    'Sales Order not found'
                );
            }

            // OLD PAID EXCEPT CURRENT ROW
            $alreadyPaid = RetailSalesOrderPaymentRecord::where(
                'sales_order_id',
                $pay['sales_order_id']
            )
                ->where('id', '!=', $id)
                ->sum('payment_amount');

            // BALANCE
            $balance = $salesOrder->grand_total_amount - $alreadyPaid;

            // VALIDATION
            if ($pay['payment_amount'] > $balance) {

                return back()->with(
                    'error',
                    'Payment amount exceeds balance amount.'
                );
            }

            // UPDATE
            $payment->update([

                'contact_id' => $request->contact_id,

                'sales_order_id' => $pay['sales_order_id'],

                'payment_date' => $request->payment_date,

                'remark' => $request->remark,

                'total_amount' => $pay['total_amount'],

                'payment_amount' => $pay['payment_amount'],
                'balance_amount' => $balance - $pay['payment_amount'],
                'previous_paid_amount' => $alreadyPaid,

                'payment_mode' => $pay['payment_mode'],

                'remark_item' => $pay['remark'] ?? null,

                'user_id' => Auth::id(),
            ]);

            DB::commit();

            return redirect()
                ->route('retail.sales-payment.index')
                ->with(
                    'success',
                    'Payment Updated Successfully'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $payment = RetailSalesOrderPaymentRecord::findOrFail($id);

        $isLatest = !RetailSalesOrderPaymentRecord::where('sales_order_id', $payment->sales_order_id)
            ->where('id', '>', $payment->id)
            ->exists();

        if (!$isLatest) {
            return redirect()->route('retail.sales-payment.index')
                ->with('error', 'Only the latest payment of a Sales Order can be deleted.');
        }

        $payment->delete();

        return redirect()
            ->back()
            ->with(
                'success',
                'Payment Deleted Successfully'
            );
    }

    public function getSalesOrderPaymentDetails($id)
    {
        $salesOrder = RetailSalesOrder::find($id);

        if (! $salesOrder) {
            return response()->json([
                'status' => false,
            ]);
        }

        // Total Order Amount
        $totalAmount = $salesOrder->grand_total_amount;

        // Already Paid Amount
        $paidTillDate = RetailSalesOrderPaymentRecord::where('sales_order_id', $id)
            ->sum('payment_amount');

        // Balance
        $balance = $totalAmount - $paidTillDate;

        return response()->json([
            'status' => true,
            'total_amount' => $totalAmount,
            'paid_till_date' => $paidTillDate,
            'balance' => $balance,
        ]);
    }

    public function getRetailSalesOrders($contactId)
    {
        $salesOrders = RetailSalesOrder::where('contact_id', $contactId)
            ->where('status', '!=', 'Pending')
            ->get();

        return response()->json($salesOrders);
    }

    public function pdf($id)
    {
        $payment = RetailSalesOrderPaymentRecord::with([
            'dealer',
            'salesOrder',
            'creator',
        ])->findOrFail($id);

        $company_settings = \App\Models\CompanySetting::first();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'retail_sales_order_payments.pdf.payment_pdf',
            compact('payment', 'company_settings')
        )->setPaper('a4', 'portrait');

        return $pdf->stream('Payment-Receipt-' . $payment->payment_number . '.pdf');
    }
}
