<?php

namespace App\Http\Controllers;

use App\Models\ItemMaster;
use App\Models\ItemStore;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockAdjustmentController extends Controller
{
    public function create()
    {
        // Get only items that exist in item_stores
        $itemIds = ItemStore::distinct()->pluck('item_id');

        $items = ItemMaster::where('status', 'active')
            ->whereIn('id', $itemIds)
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

        return view('stock_adjustment.create', compact('items'));
    }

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

            $adjustment = StockAdjustment::create([
                'adjustment_number' => StockAdjustment::generateAdjustmentNumber(),
                'adjustment_date' => $validated['adjustment_date'],
                'remarks' => $validated['remarks'] ?? null,
                'created_by' => Auth::id(),
            ]);

            // Process items
            foreach ($validated['items'] as $itemData) {
                StockAdjustmentItem::create([
                    'stock_adjustment_id' => $adjustment->id,
                    'item_id' => $itemData['item_id'],
                    'qty' => $itemData['qty'],
                    'adjustment_type' => $itemData['adjustment_type'],
                    'remark' => null,
                ]);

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
                    'transaction_no' => $adjustment->adjustment_number ?? '',
                    'transaction_date' => $validated['adjustment_date'],
                    'item_id' => $itemData['item_id'],
                    'item_name' => $item->name,
                    'brand' => $item->brand?->name ?? null,
                    'transaction_type' => $itemData['adjustment_type'] === 'add' ? 'Adjustment-In' : 'Adjustment-Out',
                    'qty' => $itemData['qty'],
                    'before_stock' => $beforeStock,
                    'after_stock' => $afterStock,
                    'purchase_price' => $item->purchase_price ?? 0,
                    'selling_price' => $item->selling_price ?? 0,
                    'created_by' => Auth::id(),
                    'operation' => $itemData['adjustment_type'],
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('stock-adjustment.create')
                ->with('success', "Stock adjustment successfully added.");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function transactions(Request $request)
    {
        $query = StockTransaction::with('item', 'createdBy');

        // Filter by item
        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        // Filter by transaction type
        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->paginate(20);

        // Get unique items and transaction types for dropdowns
        $items = ItemMaster::where('status', 'active')->orderBy('name')->get(['id', 'name']);
        $transactionTypes = StockTransaction::distinct('transaction_type')->pluck('transaction_type');

        return view('stock_adjustment.transactions', compact('transactions', 'items', 'transactionTypes'));
    }

    public function getItems(Request $request)
    {
        $query = ItemMaster::where('status', 'active');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%$search%");
        }

        $items = $query->limit(15)->get(['id', 'name']);

        return response()->json($items);
    }
}
