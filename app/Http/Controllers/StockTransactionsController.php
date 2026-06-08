<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockTransactionsRequest;
use App\Http\Requests\UpdateStockTransactionsRequest;
use App\Models\ItemMaster;
use App\Models\StockTransactions;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class StockTransactionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = StockTransactions::with([
                'creator',
                'inward',
                'outward',
            ])->orderBy('created_at')->latest();

            if ($request->item_id) {

                $data->where('item_id', $request->item_id);
            }

            if ($request->transaction_type) {

                $data->where('transaction_type', $request->transaction_type);
            }

            if ($request->from_date && $request->to_date) {

                $data->whereBetween('transaction_date', [
                    $request->from_date,
                    $request->to_date,
                ]);
            }

            $data = $data->get();

            return DataTables::of($data)

                ->addIndexColumn()

                ->addColumn('transaction_date', function ($row) {

                    return Carbon::parse(
                        $row->transaction_date
                    )->format('d/m/Y');
                })

                ->addColumn('operation', function ($row) {

                    $operation = strtolower(trim($row->operation));

                    if (in_array($operation, ['add', 'addition'])) {

                        return '
            <span class="badge bg-success">
                <i class="bi bi-plus-circle me-1"></i> Addition
            </span>
        ';

                    } elseif (in_array($operation, ['substraction', 'subtraction', 'remove'])) {

                        return '
            <span class="badge bg-danger">
                <i class="bi bi-dash-circle me-1"></i> Subtraction
            </span>
        ';

                    } else {

                        return '
            <span class="badge bg-secondary">
                '.$row->operation.'
            </span>
        ';
                    }
                })
                ->addColumn('reference', function ($row) {

                    if ($row->inward_id) {

                        return ''.($row->inward->inward_number ?? '-');

                    } elseif ($row->dispatch_id) {

                        return ''.($row->outward->dispatch_number ?? '-');

                    } else {

                        return ''.($row->transaction_no ?? '-');
                    }
                })

                // ->addColumn('selling_price', function ($row) {

                //     return $row->selling_price
                //         ? '₹ '.number_format($row->selling_price, 2)
                //         : '-';
                // })

                ->addColumn('created_by_name', function ($row) {

                    return $row->creator->name ?? 'N/A';
                })

                ->addColumn('transaction_type_badge', function ($row) {

                    $color = 'secondary';

                    if ($row->transaction_type == 'Opening Stock') {
                        $color = 'success';
                    } elseif ($row->transaction_type == 'Stock Adjustment') {
                        $color = 'warning';
                    } elseif ($row->transaction_type == 'Sale') {
                        $color = 'danger';
                    } elseif ($row->transaction_type == 'Adjustment-In') {
                        $color = 'success';
                    } elseif ($row->transaction_type == 'Dispatch') {
                        $color = 'danger';
                    } elseif ($row->transaction_type == 'Adjustment-In') {
                        $color = 'success';
                    } elseif ($row->transaction_type == 'Adjustment-Out') {
                        $color = 'danger';
                    } elseif ($row->transaction_type == 'Inward') {
                        $color = 'success';
                    }

                    return '
                    <span class="badge bg-'.$color.'">
                        '.$row->transaction_type.'
                    </span>
                ';
                })

                ->rawColumns(['operation', 'transaction_type_badge'])

                ->make(true);
        }

        $items = ItemMaster::whereIn('id', function ($query) {
            $query->select('item_id')
                ->from('stock_transactions')
                ->distinct();
        })
            ->where('status', 'active')
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();

        $transactionTypes = StockTransactions::distinct('transaction_type')
            ->pluck('transaction_type')
            ->sort()
            ->values()
            ->all();

        return view('inventory.stock_transaction.index', compact('items', 'transactionTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStockTransactionsRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(StockTransactions $stockTransactions)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockTransactions $stockTransactions)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStockTransactionsRequest $request, StockTransactions $stockTransactions)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockTransactions $stockTransactions)
    {
        //
    }
}
