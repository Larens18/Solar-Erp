<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\DealerBom;
use App\Models\SalesOrder;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DealerReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:Tab-Dealer');
    }

    public function salesDispatchReport(Request $request)
    {
        $dealers = Dealer::orderBy('name')->get(['id', 'name']);
        
        // Lists for dropdown filters
        $soListQuery = SalesOrder::query();

        if ($request->filled('dealer_id')) {

            $soListQuery->where('dealer_id', $request->dealer_id);

        }

        $salesOrdersList = $soListQuery->orderBy('sales_order_number')->get(['id', 'sales_order_number']);



        $quotationListQuery = \App\Models\Quotation::query();

        if ($request->filled('dealer_id')) {

            $quotationListQuery->where('dealer_id', $request->dealer_id);

        }

        $quotationsList = $quotationListQuery->orderBy('quotation_no')->get(['id', 'quotation_no']);

        $bomListQuery = DealerBom::query();
        if ($request->filled('so_number')) {
            $bomListQuery->whereHas('salesOrder', function ($q) use ($request) {
                $q->where('sales_order_number', $request->so_number);
            });
        } elseif ($request->filled('dealer_id')) {
            $bomListQuery->whereHas('salesOrder', function ($q) use ($request) {
                $q->where('dealer_id', $request->dealer_id);
            });
        }
        $bomsList = $bomListQuery->orderBy('bom_number')->get(['id', 'bom_number']);

        $dispatchListQuery = \App\Models\Dispatch::query();
        if ($request->filled('bom_number')) {
            $dispatchListQuery->whereHas('bom', function ($q) use ($request) {
                $q->where('bom_number', $request->bom_number);
            });
        } elseif ($request->filled('so_number')) {
            $dispatchListQuery->whereHas('sale_order', function ($q) use ($request) {
                $q->where('sales_order_number', $request->so_number);
            });
        } elseif ($request->filled('dealer_id')) {
            $dispatchListQuery->whereHas('sale_order', function ($q) use ($request) {
                $q->where('dealer_id', $request->dealer_id);
            });
        }
        $dispatchesList = $dispatchListQuery->orderBy('dispatch_number')->get(['id', 'dispatch_number']);

        $query = SalesOrder::query()
            ->with([
                'dealer',
                'quotation',
                'boms.items.dispatchItems.dispatch'
            ])
            ->latest('id');

        // Apply filters
        if ($request->filled('dealer_id')) {
            $query->where('dealer_id', $request->dealer_id);
        }

        if ($request->filled('so_number')) {

            $query->where('sales_order_number', $request->so_number);

        }



        if ($request->filled('quotation_no')) {

            $query->whereHas('quotation', function ($q) use ($request) {

                $q->where('quotation_no', $request->quotation_no);

            });

        }

        if ($request->filled('bom_number')) {
            $query->whereHas('boms', function ($q) use ($request) {
                $q->where('bom_number', $request->bom_number);
            });
        }

        if ($request->filled('dispatch_number')) {
            $query->whereHas('boms.items.dispatchItems.dispatch', function ($q) use ($request) {
                $q->where('dispatch_number', $request->dispatch_number);
            });
        }

        // Time span filters on sales_order_date (default to today)
        $timeSpan = $request->get('time_span', 'today');
        if ($timeSpan !== 'custom') {
            if ($timeSpan === 'today') {
                $query->whereDate('sales_order_date', now()->toDateString());
            } elseif ($timeSpan === 'yesterday') {
                $query->whereDate('sales_order_date', now()->subDay()->toDateString());
            } elseif ($timeSpan === 'week') {
                $query->whereBetween('sales_order_date', [
                    now()->startOfWeek()->toDateString(),
                    now()->endOfWeek()->toDateString()
                ]);
            } elseif ($timeSpan === 'month') {
                $query->whereBetween('sales_order_date', [
                    now()->startOfMonth()->toDateString(),
                    now()->endOfMonth()->toDateString()
                ]);
            }
        }

        // Custom Date Range
        if ($request->filled('from_date')) {
            $query->whereDate('sales_order_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('sales_order_date', '<=', $request->to_date);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('sales_order_number', 'like', "%{$search}%")
                  ->orWhereHas('dealer', function ($dq) use ($search) {
                      $dq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('quotation', function ($qq) use ($search) {
                      $qq->where('quotation_no', 'like', "%{$search}%");
                  })
                  ->orWhereHas('boms', function ($bq) use ($search) {
                      $bq->where('bom_number', 'like', "%{$search}%")
                        ->orWhereHas('items', function ($iq) use ($search) {
                            $iq->where('qty', 'like', "%{$search}%")
                               ->orWhereHas('item', function ($itemQ) use ($search) {
                                   $itemQ->where('name', 'like', "%{$search}%");
                               });
                        });
                  })
                  ->orWhereHas('boms.items.dispatchItems.dispatch', function ($dispQ) use ($search) {
                      $dispQ->where('dispatch_number', 'like', "%{$search}%");
                  });
            });
        }

        // Paginate Sales Orders with a large limit so client-side DataTable handles pagination
        $salesOrders = $query->paginate(10000);

        // Build flat rows representation with rowspan calculations grouped by BOM and item
        $rows = [];
        $soSpans = [];

        foreach ($salesOrders as $so) {
            $soRowCount = 0;
            
            // Get all BOMs for this Sales Order
            $bomsQuery = \App\Models\DealerBom::where('sales_order_id', $so->id);

            if ($request->filled('bom_number')) {
                $bomsQuery->where('bom_number', $request->bom_number);
            }

            if ($request->filled('dispatch_number')) {
                $bomsQuery->whereHas('items.dispatchItems.dispatch', function ($q) use ($request) {
                    $q->where('dispatch_number', $request->dispatch_number);
                });
            }

            $boms = $bomsQuery->with([
                'items' => function ($q) use ($request) {
                    $q->with([
                        'dispatchItems' => function ($dq) use ($request) {
                            $dq->with('dispatch');
                            if ($request->filled('dispatch_number')) {
                                $dq->whereHas('dispatch', function ($dispQ) use ($request) {
                                    $dispQ->where('dispatch_number', $request->dispatch_number);
                                });
                            }
                        }
                    ]);
                    if ($request->filled('dispatch_number')) {
                        $q->whereHas('dispatchItems.dispatch', function ($dispQ) use ($request) {
                            $dispQ->where('dispatch_number', $request->dispatch_number);
                        });
                    }
                }
            ])->get();

            if ($boms->isEmpty()) {
                $soRowCount = 1;
                $rows[] = [
                    'so' => $so,
                    'bom' => null,
                    'item' => null,
                    'dispatch' => null,
                    'is_first_so' => false,
                    'is_first_bom' => true,
                    'bom_rowspan' => 1,
                    'is_first_item' => true,
                    'item_rowspan' => 1,
                ];
            } else {
                foreach ($boms as $bom) {
                    $bomRowCount = 0;
                    $bomItems = $bom->items;

                    if ($bomItems->isEmpty()) {
                        $bomRowCount = 1;
                        $soRowCount += 1;
                        $rows[] = [
                            'so' => $so,
                            'bom' => $bom,
                            'item' => null,
                            'dispatch' => null,
                            'is_first_so' => false,
                            'is_first_bom' => true,
                            'bom_rowspan' => 1,
                            'is_first_item' => true,
                            'item_rowspan' => 1,
                        ];
                    } else {
                        // Calculate item and BOM row counts
                        $itemRowCounts = [];
                        foreach ($bomItems as $item) {
                            $dispatchItems = $item->dispatchItems;
                            $count = $dispatchItems->isEmpty() ? 1 : $dispatchItems->count();
                            $itemRowCounts[$item->id] = $count;
                            $bomRowCount += $count;
                        }

                        $soRowCount += $bomRowCount;

                        $firstBomRow = true;
                        foreach ($bomItems as $item) {
                            $dispatchItems = $item->dispatchItems;
                            $itemRowCount = $itemRowCounts[$item->id];

                            $firstItemRow = true;
                            if ($dispatchItems->isEmpty()) {
                                $rows[] = [
                                    'so' => $so,
                                    'bom' => $bom,
                                    'item' => $item,
                                    'dispatch' => null,
                                    'is_first_so' => false,
                                    'is_first_bom' => $firstBomRow,
                                    'bom_rowspan' => $bomRowCount,
                                    'is_first_item' => $firstItemRow,
                                    'item_rowspan' => $itemRowCount,
                                ];
                                $firstBomRow = false;
                                $firstItemRow = false;
                            } else {
                                foreach ($dispatchItems as $di) {
                                    $rows[] = [
                                        'so' => $so,
                                        'bom' => $bom,
                                        'item' => $item,
                                        'dispatch' => $di,
                                        'is_first_so' => false,
                                        'is_first_bom' => $firstBomRow,
                                        'bom_rowspan' => $bomRowCount,
                                        'is_first_item' => $firstItemRow,
                                        'item_rowspan' => $itemRowCount,
                                    ];
                                    $firstBomRow = false;
                                    $firstItemRow = false;
                                }
                            }
                        }
                    }
                }
            }
            $soSpans[$so->id] = $soRowCount;
        }

        // Determine first occurrences for Sales Order
        $lastSoId = null;
        foreach ($rows as &$row) {
            if ($row['so']->id !== $lastSoId) {
                $row['is_first_so'] = true;
                $row['so_rowspan'] = $soSpans[$row['so']->id];
                $lastSoId = $row['so']->id;
            }
        }
        unset($row);

        return view('dealer_reports.sales_dispatch', compact('dealers', 'salesOrders', 'rows', 'salesOrdersList', 'quotationsList', 'bomsList', 'dispatchesList'));
    }

    public function getFilterOptions(Request $request)
    {
        $dealerId = $request->get('dealer_id');

        $soNumber = $request->get('so_number');

        $quotationNo = $request->get('quotation_no');

        $bomNumber = $request->get('bom_number');



        // Validate SO against Quotation

        if ($soNumber && $quotationNo) {

            $isValidSo = SalesOrder::where('sales_order_number', $soNumber)

                ->whereHas('quotation', function ($q) use ($quotationNo) {

                    $q->where('quotation_no', $quotationNo);

                })->exists();

            if (!$isValidSo) {

                $soNumber = null;

            }

        }



        // Validate BOM against SO or Quotation

        if ($bomNumber) {

            $bomQueryVal = DealerBom::where('bom_number', $bomNumber);

            if ($soNumber) {

                $bomQueryVal->whereHas('salesOrder', function ($q) use ($soNumber) {

                    $q->where('sales_order_number', $soNumber);

                });

            } elseif ($quotationNo) {

                $bomQueryVal->whereHas('salesOrder.quotation', function ($q) use ($quotationNo) {

                    $q->where('quotation_no', $quotationNo);

                });

            }

            if (!$bomQueryVal->exists()) {

                $bomNumber = null;

            }

        }

        // 1. Sales Orders

        $soQuery = SalesOrder::query();

        if ($dealerId) {

            $soQuery->where('dealer_id', $dealerId);

        }

        if ($quotationNo) {

            $soQuery->whereHas('quotation', function ($q) use ($quotationNo) {

                $q->where('quotation_no', $quotationNo);

            });

        }

        $salesOrders = $soQuery->orderBy('sales_order_number')->get(['id', 'sales_order_number']);



        // 1.5 Quotations

        $quotationQuery = \App\Models\Quotation::query();

        if ($dealerId) {

            $quotationQuery->where('dealer_id', $dealerId);

        }

        if ($soNumber) {

            $quotationIds = SalesOrder::where('sales_order_number', $soNumber)->pluck('quotation_id');

            $quotationQuery->whereIn('id', $quotationIds);

        }

        $quotations = $quotationQuery->orderBy('quotation_no')->get(['id', 'quotation_no']);

        // 2. BOMs
        $bomQuery = DealerBom::query();
        if ($soNumber) {
            $bomQuery->whereHas('salesOrder', function ($q) use ($soNumber) {
                $q->where('sales_order_number', $soNumber);
            });
        } elseif ($quotationNo) {
            $bomQuery->whereHas('salesOrder.quotation', function ($q) use ($quotationNo) {
                $q->where('quotation_no', $quotationNo);
            });
        } elseif ($dealerId) {
            $bomQuery->whereHas('salesOrder', function ($q) use ($dealerId) {
                $q->where('dealer_id', $dealerId);
            });
        }
        $boms = $bomQuery->orderBy('bom_number')->get(['id', 'bom_number']);

        // 3. Dispatches
        $dispatchQuery = \App\Models\Dispatch::query();
        if ($bomNumber) {
            $dispatchQuery->whereHas('bom', function ($q) use ($bomNumber) {
                $q->where('bom_number', $bomNumber);
            });
        } elseif ($soNumber) {
            $dispatchQuery->whereHas('sale_order', function ($q) use ($soNumber) {
                $q->where('sales_order_number', $soNumber);
            });
        } elseif ($quotationNo) {
            $dispatchQuery->whereHas('sale_order.quotation', function ($q) use ($quotationNo) {
                $q->where('quotation_no', $quotationNo);
            });
        } elseif ($dealerId) {
            $dispatchQuery->whereHas('sale_order', function ($q) use ($dealerId) {
                $q->where('dealer_id', $dealerId);
            });
        }
        $dispatches = $dispatchQuery->orderBy('dispatch_number')->get(['id', 'dispatch_number']);

        return response()->json([

            'sales_orders' => $salesOrders,

            'quotations' => $quotations,

            'boms' => $boms,

            'dispatches' => $dispatches

        ]);
    }
}
