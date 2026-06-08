<?php

namespace App\Http\Controllers;

use App\Helpers\GetItemName;
use App\Helpers\StockTransactionHelper;
use App\Models\ItemMaster;
use App\Models\ItemStore;
use App\Models\Stock;
use App\Models\StockTransaction;
use App\Models\StockTransactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class ItemStoreController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = ItemStore::latest()->get();

            return DataTables::of($data)

                ->addIndexColumn()

                ->addColumn('item_name', function ($row) {

                    return '
                    <div class="fw-semibold text-dark">
                        '.$row->item_name.'
                    </div>
                ';
                })

                ->addColumn('category', function ($row) {

                    return '
                    <span class="badge bg-light text-dark border">
                        '.$row->category.'
                    </span>
                ';
                })

                ->addColumn('hsn', function ($row) {

                    return '
                    <span class="badge bg-success">
                        '.$row->hsn.'
                    </span>
                ';
                })

                ->addColumn('available_qty', function ($row) {

                    return '
        <span class="badge rounded-pill bg-success text-success border border-success fs-6 px-3 py-2" style="background-color:#d1e7dd !important;">
            '.$row->available_qty.'
        </span>
    ';
                })

                // ->addColumn('purchase_value', function ($row) {

                //     return '₹ '.number_format($row->total_purchase_price, 2);
                // })

                // ->addColumn('selling_value', function ($row) {

                //     return '₹ '.number_format($row->total_selling_price, 2);
                // })
                ->addColumn('purchase_value', function ($row) {

                    $totalQty = StockTransactions::where('item_id', $row->item_id)
                        ->sum('qty');

                    $totalPurchaseAmount = StockTransactions::where('item_id', $row->item_id)
                        ->sum('total_purchase_price');

                    $avgPurchase = 0;

                    if ($totalQty > 0) {

                        $avgPurchase = $totalPurchaseAmount / $totalQty;
                    }

                    return '₹ '.number_format($avgPurchase, 2);
                })
                ->addColumn('selling_value', function ($row) {

                    $totalQty = StockTransactions::where('item_id', $row->item_id)
                        ->sum('qty');

                    $totalSellingAmount = StockTransactions::where('item_id', $row->item_id)
                        ->sum('total_selling_price');

                    $avgSelling = 0;

                    if ($totalQty > 0) {

                        $avgSelling = $totalSellingAmount / $totalQty;
                    }

                    return '₹ '.number_format($avgSelling, 2);
                })
                ->addColumn('action', function ($row) {
                    return view('inventory.item_store.action', [
                        'row' => $row,
                        'status' => $row->status,
                    ])->render();
                })

                ->rawColumns([
                    'item_name',
                    'category',
                    'hsn',
                    'available_qty',
                    'action',
                ])

                ->make(true);
        }

        return view('inventory.item_store.index');
    }

    public function create()
    {
        $item_masters = ItemMaster::where('status', 'active')
            ->orderBy('name')
            ->get()
            ->map(function ($i) {

                $hsn = $i->getHsnGstDetails();
                // $latestPrice = $i->itemkitpricemaster;

                return [
                    'id' => $i->id,
                    'name' => $i->name,
                    'category_id' => $i->category_id,
                    'brand_id' => $i->brand_id,
                    'unit_id' => $i->unit_id,
                    'unit' => $i->unit?->name ?? '',
                    'hsn_code' => $i->hsn_code ?? '',
                    'gst_percent' => $hsn['gst'] ?? '',
                    'selling_price' => $i->selling_price ?? '',
                    'purchase_price' => $i->purchase_price ?? '',
                    'effective_date' => $hsn['effective_date_formatted'] ?? '',
                    'category_name' => $i->category?->name ?? '',
                    'brand_name' => $i->brand?->name ?? '',
                ];
            });
        $items = ItemMaster::where('status', 'active')
            ->orderBy('name')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'hsn_code' => $item->hsn_code,
                    'unit_name' => $item->unit->name ?? 'N/A',
                ];
            });

        return view('inventory.item_store.create', compact('item_masters', 'items'));

    }

    // public function store(Request $request)
    // {
    //     // dd($request->all());
    //       try {

    //         DB::beginTransaction();

    // $opening_stock = [
    //     'item_id' => $request->item_id,
    //     'item_name' => GetItemName::getitemname($request->item_id, 'item'),
    //     'item_category' => $request->item_category,
    //     'brand' => $request->brand,
    //     'unit' => $request->unit,
    //     'hsn_code' => $request->hsn_code,
    //     'gst' => $request->gst,
    //     'stock_entry_date' => $request->stock_entry_date,
    //     'opening_stock_qty' => $request->opening_stock_qty,
    //     'qty' => $request->opening_stock_qty,
    //     'purchase_price' => $request->purchase_price,
    //     // 'margin_percentage' => $request->margin_percentage,
    //     'selling_price' => $request->selling_price,
    //     'total_purchase_amount' => $request->total_purchase_amount,
    //     'total_selling_amount' => $request->total_selling_amount,
    //     'remarks' => $request->remarks,
    // ];

    // $stock = Stock::create($opening_stock);
    // $exist_item = ItemStore::where('item_id', $request->item_id)->exists();
    // if ($exist_item) {
    //     $old_qty = ItemStore::where('item_id', $request->item_id)->first();
    //     $add_qty = $old_qty->available_qty + $request->opening_stock_qty;

    //     $transaction = [

    //         'transaction_no' => StockTransactionHelper::transaction_no(),

    //         'transaction_date' => $request->stock_entry_date,

    //         'item_id' => $request->item_id,

    //         'item_name' => GetItemName::getitemname($request->item_id, 'item'),

    //         'transaction_type' => 'Opening Stock',

    //         'qty' => $request->opening_stock_qty,

    //         'before_stock' => $old_qty->available_qty,

    //         'after_stock' => $add_qty,

    //         'purchase_price' => $request->purchase_price,

    //         'selling_price' => $request->selling_price,

    //         'created_by' => Auth::id(),

    //         'remarks' => $request->remarks,

    //         'total_purchase_price' => $request->total_purchase_amount,

    //         'total_selling_price' => $request->total_selling_amount,

    //         'stock_id' => $stock->id,
    //         'operation' => 'addition'
    //     ];
    //     StockTransactions::create($transaction);

    //     ItemStore::where('item_id', $request->item_id)
    //         ->update([
    //             'available_qty' => $add_qty,
    //         ]);
    // } else {

    //     $transaction = [
    //         'transaction_no' => StockTransactionHelper::transaction_no(),
    //         'transaction_date' => $request->stock_entry_date,
    //         'item_id' => $request->item_id,
    //         'item_name' => GetItemName::getitemname($request->item_id, 'item'),
    //         'transaction_type' => 'Opening Stock',
    //         'qty' => $request->opening_stock_qty,
    //         'before_stock' => '0',
    //         'after_stock' => $request->opening_stock_qty,
    //         'purchase_price' => $request->purchase_price,
    //         'selling_price' => $request->selling_price,
    //         'created_by' => Auth::id(),
    //         'remarks' => $request->remark,
    //         'total_purchase_price' => $request->total_purchase_amount,
    //         'total_selling_price' => $request->total_selling_amount,
    //         'stock_id' => $stock->id,
    //         'operation' => 'addition'
    //     ];
    //     StockTransactions::create($transaction);

    //     $item_store = [
    //         'item_id' => $request->item_id,
    //         'item_name' => GetItemName::getitemname($request->item_id, 'item'),
    //         'category' => $request->item_category,
    //         'brand' => $request->brand,
    //         'unit' => $request->unit,
    //         'hsn' => $request->hsn_code,
    //         'available_qty' => $request->opening_stock_qty,
    //         'purchase_value' => $request->purchase_price,
    //         'selling_value' => $request->selling_price,
    //         'total_purchase_price' => $request->total_purchase_amount,
    //         'total_selling_price' => $request->total_selling_amount, ];

    //     ItemStore::create($item_store);
    // }

    //  // Insert new items

    //     DB::commit();

    //    return redirect()->route('item-store.index')->with('success', 'Item Stock Created Successfully');
    // } catch (\Exception $e) {
    //     DB::rollBack();
    //     Log::error('Quotation Update Error: '.$e->getMessage());
    //     return back()->withInput()->with('error', 'Failed to Item: '.$e->getMessage());

    // }

    // }
    // return redirect()->route('item-store.index')->with('success', 'Item Stock Created Successfully');
    // }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'adjustment_date' => 'required|date',
            'remarks' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:item_masters,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.adjustment_type' => 'required|in:add,remove',
        ]);

        try {
            DB::beginTransaction();

            // Get all item IDs from validated data
            $itemIds = array_column($validated['items'], 'item_id');

            // Batch fetch items and stores
            $items = ItemMaster::whereIn('id', $itemIds)->with('brand', 'category', 'unit')->get()->keyBy('id');
            $stores = ItemStore::whereIn('item_id', $itemIds)->get()->keyBy('item_id');

            // Validate removal operations - check if item exists in item_stores
            foreach ($validated['items'] as $itemData) {
                if ($itemData['adjustment_type'] === 'remove' && ! isset($stores[$itemData['item_id']])) {
                    throw new \Exception("Item '{$items[$itemData['item_id']]->name}' is not found in the store. Cannot remove non-existent stock.");
                }
            }

            // Process items
            foreach ($validated['items'] as $itemData) {

                // Create stock transaction entry
                $item = $items[$itemData['item_id']];
                $beforeStock = $stores[$itemData['item_id']]?->available_qty ?? 0;
                $adjustmentQty = $itemData['adjustment_type'] === 'add' ? $itemData['qty'] : -$itemData['qty'];
                $afterStock = $beforeStock + $adjustmentQty;

                // Update or create item_stores entry
                if ($itemData['adjustment_type'] === 'add') {
                    ItemStore::updateOrCreate(
                        ['item_id' => $itemData['item_id']],
                        [
                            'item_name' => $item->name,
                            'category' => $item->category?->name ?? null,
                            'unit' => $item->unit?->name ?? null,
                            'hsn' => $item->hsn_code,
                            'available_qty' => $afterStock,
                            'purchase_value' => $item->purchase_price ?? 0,
                            'selling_value' => $item->selling_price ?? 0,
                            'total_purchase_price' => ($item->purchase_price ?? 0) * $afterStock,
                            'total_selling_price' => ($item->selling_price ?? 0) * $afterStock,
                        ]
                    );
                } else {
                    // For remove operations, update all relevant fields
                    ItemStore::where('item_id', $itemData['item_id'])
                        ->update([
                            'available_qty' => $afterStock,
                            'total_purchase_price' => ($item->purchase_price ?? 0) * $afterStock,
                            'total_selling_price' => ($item->selling_price ?? 0) * $afterStock,
                        ]);
                }

                StockTransaction::create([
                    'transaction_no' => StockTransactionHelper::transaction_no(),
                    'transaction_date' => now()->toDateString(),
                    'item_id' => $itemData['item_id'],
                    'item_name' => $item->name,
                    'brand' => $item->brand?->name ?? null,
                    'transaction_type' => 'Opening Stock',
                    'qty' => $itemData['qty'],
                    'before_stock' => $beforeStock,
                    'after_stock' => $afterStock,
                    'purchase_price' => $item->purchase_price ?? 0,
                    'selling_price' => $item->selling_price ?? 0,
                    'created_by' => Auth::id(),
                    'operation' => 'Addition',
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('item-store.index')->with('success', 'Item Stock Created Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function getItemStock($id)
    {
        $stock = ItemStore::where('item_id', $id)->sum('available_qty');

        return response()->json([
            'available_stock' => $stock,
        ]);
    }

    public function show($id)
    {
        $item = ItemStore::findOrFail($id);

        $stocks = Stock::where('item_id', $item->item_id)->get();

        return view('inventory.item_store.show', compact('item', 'stocks'));

    }
}
