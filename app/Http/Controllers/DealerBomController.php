<?php

namespace App\Http\Controllers;

use App\Models\DealerBom;
use App\Models\DealerBomItem;
use App\Models\ItemMaster;
use App\Models\KitMaster;
use App\Models\SalesOrder;
use App\Models\SalesOrderItems as SalesOrderItem;
use App\Services\TaxonomyGenerator;
use Illuminate\Http\Request;

class DealerBomController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Dealer')->except(['searchItems', 'getBomItems']);
        $this->middleware('permission:Dealer-BOM-Index', ['only' => ['index']]);
        $this->middleware('permission:Dealer-BOM-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Dealer-BOM-View', ['only' => ['show']]);
        $this->middleware('permission:Dealer-BOM-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Dealer-BOM-Delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $boms = DealerBom::with(['salesOrder', 'creator'])->latest()->paginate(15);

        return view('dealer_boms.index', compact('boms'));
    }

    public function create(Request $request)
    {
        $salesOrder = null;
        $soItems = collect([]);
        $itemDetails = [];
        $itemsByKit = [];

        if ($request->has('sales_order_id')) {
            $salesOrder = SalesOrder::with(['items'])->findOrFail($request->sales_order_id);

            // Get all BOM items already added for this SO with quantities
            $bomItems = DealerBomItem::whereHas('bom', function ($query) use ($salesOrder) {
                $query->where('sales_order_id', $salesOrder->id);
            })->get();

            // Calculate quantities for each item - show ALL items
            $itemDetails = [];
            $expandedItems = [];

            foreach ($salesOrder->items as $item) {
                $totalQty = (int) $item->qty;

                // If it's a kit, expand it
                if ($item->type === 'kit') {
                    try {
                        $kit = KitMaster::find($item->ref_id);
                        if ($kit) {
                            $expandedKitItems = $kit->expandToItems($totalQty);

                            foreach ($expandedKitItems as $expandedItem) {
                                $expandedItemId = 'kit_'.$item->id.'_'.$expandedItem['ref_id'];

                                // Calculate added qty for this expanded item
                                $addedQty = $bomItems->filter(function ($bi) use ($item, $expandedItem) {
                                    return $bi->sales_order_item_id == $item->id &&
                                           $bi->item_id == $expandedItem['ref_id'];
                                })->sum('qty');

                                $remainingQty = (int) $expandedItem['qty'] - (int) $addedQty;

                                // Show ALL items regardless of remaining qty
                                $expandedItems[] = (object) [
                                    'id' => $expandedItemId,
                                    'item_name' => $expandedItem['label'],
                                    'qty' => $expandedItem['qty'],
                                    'type' => 'item',
                                    'ref_id' => $expandedItem['ref_id'],
                                    'is_from_kit' => true,
                                    'kit_item_id' => $item->id,
                                    'kit_name' => $item->item_name,
                                ];

                                $itemDetails[$expandedItemId] = [
                                    'total_qty' => (int) $expandedItem['qty'],
                                    'added_qty' => (int) $addedQty,
                                    'remaining_qty' => $remainingQty,
                                ];
                            }
                        }
                    } catch (\Exception $e) {
                        // If kit expansion fails, skip it
                    }
                } else {
                    // Regular item
                    $addedQty = (int) $bomItems->where('sales_order_item_id', $item->id)->sum('qty');
                    $remainingQty = $totalQty - $addedQty;

                    $itemDetails[$item->id] = [
                        'total_qty' => $totalQty,
                        'added_qty' => $addedQty,
                        'remaining_qty' => $remainingQty,
                    ];

                    // Show ALL items regardless of remaining qty
                    $expandedItems[] = $item;
                }
            }

            // Group items by kit for display
            $groupedItems = [];
            $itemsByKit = [];

            foreach ($expandedItems as $item) {
                if ($item->is_from_kit ?? false) {
                    $kitKey = $item->kit_name.'_'.$item->kit_item_id;
                    if (! isset($itemsByKit[$kitKey])) {
                        $itemsByKit[$kitKey] = [
                            'kit_name' => $item->kit_name,
                            'kit_id' => $item->kit_item_id,
                            'items' => [],
                        ];
                    }
                    $itemsByKit[$kitKey]['items'][] = $item;
                } else {
                    // Items not from kit go to a separate group
                    if (! isset($itemsByKit['_no_kit'])) {
                        $itemsByKit['_no_kit'] = [
                            'kit_name' => 'Direct Items',
                            'kit_id' => null,
                            'items' => [],
                        ];
                    }
                    $itemsByKit['_no_kit']['items'][] = $item;
                }
            }

            $soItems = collect($expandedItems);
        }

        return view('dealer_boms.create', compact('salesOrder', 'soItems', 'itemDetails', 'itemsByKit'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sales_order_id' => 'nullable|exists:sales_orders,id',
            'items' => 'required|array',
        ]);

        $bomNumber = TaxonomyGenerator::generateTaxonomy(DealerBom::class, 'bom_number', 'DBOM');
        // dd($bomNumber);
        $bom = DealerBom::create([
            'bom_number' => $bomNumber,
            'sales_order_id' => $request->sales_order_id,
            'created_by' => auth()->id(),
            'notes' => $request->notes,
        ]);
        // dd($request->items);
        foreach ($request->items as $item) {
            $bomQty = (float) ($item['qty'] ?? 0);
            $itemType = $item['type'] ?? 'item';
            $itemId = $item['item_id'] ?? null;
            $itemName = $item['item_name'] ?? null;
            $remark = $item['remark'] ?? null;

            if (! empty($item['sales_order_item_id'])) {
                $soItem = SalesOrderItem::findOrFail($item['sales_order_item_id']);
                if ($soItem->type === 'kit' && empty($itemId)) {
                    $kit = KitMaster::findOrFail($soItem->ref_id);
                    $expandedItems = $kit->expandToItems($bomQty);
                    foreach ($expandedItems as $expandedItem) {
                        $kitPathInfo = ! empty($expandedItem['path'])
                            ? 'From Kit: '.implode(' > ', $expandedItem['path'])
                            : null;
                        DealerBomItem::create([
                            'dealer_bom_id' => $bom->id,
                            'sales_order_item_id' => $soItem->id,

                            'item_type' => 'item',
                            'item_id' => $expandedItem['ref_id'],
                            'item_name' => $expandedItem['label'],

                            'kit_id' => $soItem->ref_id,
                            'kit_name' => $soItem->item_name ?? '',

                            'qty' => $expandedItem['qty'],
                            'rem_qty' => $expandedItem['qty'],

                            'remark' => $remark ?? $kitPathInfo,

                            'source' => 'sales_order',
                        ]);
                    }

                } else {
                    DealerBomItem::create([
                        'dealer_bom_id' => $bom->id,
                        'sales_order_item_id' => $soItem->id,

                        'item_type' => 'item',
                        'item_id' => $itemId ?: $soItem->ref_id,
                        'item_name' => $itemName ?: $soItem->item_name,

                        'kit_id' => $soItem->type === 'kit' ? $soItem->ref_id : null,
                        'kit_name' => $soItem->type === 'kit' ? ($soItem->item_name ?? '') : null,

                        'qty' => $bomQty,
                        'rem_qty' => $bomQty,

                        'remark' => $remark,

                        'source' => 'sales_order',
                    ]);
                }

            } elseif ($itemId && $itemName) {

                if ($itemType === 'kit') {

                    $kit = KitMaster::findOrFail($itemId);

                    $expandedItems = $kit->expandToItems($bomQty);

                    foreach ($expandedItems as $expandedItem) {

                        DealerBomItem::create([
                            'dealer_bom_id' => $bom->id,
                            'sales_order_item_id' => null,

                            'item_type' => 'item',

                            'item_id' => $expandedItem['ref_id'],
                            'item_name' => $expandedItem['label'],

                            'kit_id' => $itemId,
                            'kit_name' => $itemName,

                            'qty' => $expandedItem['qty'],
                            'rem_qty' => $expandedItem['qty'],

                            'remark' => $remark ??
                                (! empty($expandedItem['path'])
                                    ? 'From Manual Kit: '.$itemName
                                    : null),

                            'source' => 'manual',
                        ]);
                    }

                } else {

                    DealerBomItem::create([
                        'dealer_bom_id' => $bom->id,
                        'sales_order_item_id' => null,

                        'item_type' => 'item',

                        'item_id' => $itemId,
                        'item_name' => $itemName,

                        'kit_id' => $item['kit_id'] ?? null,
                        'kit_name' => $item['kit_name'] ?? null,

                        'qty' => $bomQty,
                        'rem_qty' => $bomQty,

                        'remark' => $remark,

                        'source' => 'manual',
                    ]);
                }
            }
        }

        return redirect()
            ->route('dealer.bom.index')
            ->with('success', 'Dealer BOM created successfully!');
    }

    public function show(DealerBom $bom)
    {
        $bom->load(['salesOrder', 'creator', 'items']);

        return view('dealer_boms.show', compact('bom'));
    }

    public function edit(DealerBom $bom)
    {
        $bom->load(['salesOrder', 'items']);
        $salesOrder = $bom->salesOrder;

        return view('dealer_boms.edit', compact('bom', 'salesOrder'));
    }

    public function update(Request $request, DealerBom $bom)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.qty' => 'required|numeric|min:1',
        ]);

        $bom->update([
            'notes' => $request->notes,
        ]);

        $existingItems = $bom->items;
        $matchedIds = []; // Track which existing items we've matched

        foreach ($request->items as $item) {

            $qty = (float) $item['qty'];

            $soItemId = $item['sales_order_item_id'] ?? null;

            $itemId = $item['item_id'] ?? null;
            $itemName = $item['item_name'] ?? null;

            $itemType = $item['type'] ?? 'item';

            $kitId = $item['kit_id'] ?? null;
            $kitName = $item['kit_name'] ?? null;

            $remark = $item['remark'] ?? null;

            $source = $soItemId ? 'sales_order' : 'manual';

            if ($soItemId && ! $itemId) {

                $soItem = SalesOrderItem::find($soItemId);

                if ($soItem) {

                    $itemId = $soItem->ref_id;

                    if (! $itemName) {
                        $itemName = $soItem->item_name;
                    }
                }
            }

            if (! $itemId || ! $itemName) {
                continue;
            }

            if ($itemType === 'kit') {

                $kit = KitMaster::findOrFail($itemId);

                $expandedItems = $kit->expandToItems($qty);

                foreach ($expandedItems as $expandedItem) {

                    $existing = $existingItems->first(function ($row) use ($expandedItem, $itemId, $soItemId, $matchedIds) {

                        // Skip if already matched
                        if (\in_array($row->id, $matchedIds)) {
                            return false;
                        }

                        if ($soItemId) {
                            return $row->sales_order_item_id == $soItemId
                                && $row->item_id == $expandedItem['ref_id'];
                        }

                        return $row->item_id == $expandedItem['ref_id']
                            && $row->kit_id == $itemId;
                    });

                    $data = [
                        'dealer_bom_id' => $bom->id,

                        'sales_order_item_id' => $soItemId,

                        'item_type' => 'item',

                        'item_id' => $expandedItem['ref_id'],
                        'item_name' => $expandedItem['label'],

                        'kit_id' => $itemId,
                        'kit_name' => $itemName,

                        'qty' => $expandedItem['qty'],
                        'rem_qty' => $expandedItem['qty'],

                        'remark' => $remark,

                        'source' => $source,
                    ];

                    if ($existing) {

                        if (($item['dispatched_qty'] ?? 0) <= 0) {
                            $existing->update($data);
                            $matchedIds[] = $existing->id;
                        }

                    } else {

                        DealerBomItem::create($data);
                    }
                }

            } else {
                $existing = $existingItems->first(function ($row) use ($itemId, $soItemId, $matchedIds) {

                    // Skip if already matched
                    if (in_array($row->id, $matchedIds)) {
                        return false;
                    }

                    if ($soItemId) {
                        return $row->sales_order_item_id == $soItemId
                            && $row->item_id == $itemId;
                    }

                    return $row->item_id == $itemId;
                });

                $data = [
                    'dealer_bom_id' => $bom->id,

                    'sales_order_item_id' => $soItemId,

                    'item_type' => 'item',

                    'item_id' => $itemId,
                    'item_name' => $itemName,

                    'kit_id' => $item['kit_id'] ?? null,
                    'kit_name' => $item['kit_name'] ?? null,

                    'qty' => $qty,

                    'remark' => $remark,

                    'source' => $source,
                ];

                if ($existing) {

                    if (($item['dispatched_qty'] ?? 0) <= 0) {

                        $data['rem_qty'] = $qty;

                        $existing->update($data);
                        $matchedIds[] = $existing->id;
                    }

                } else {

                    $data['rem_qty'] = $qty;

                    DealerBomItem::create($data);
                }
            }
        }
        if ($request->filled('removed_items')) {

            DealerBomItem::where('dealer_bom_id', $bom->id)
                ->whereIn('id', json_decode($request->removed_items, true) ?? [])
                ->delete();
        }

        return redirect()
            ->route('dealer.bom.index')
            ->with('success', 'Dealer BOM updated successfully!');
    }

    public function destroy(DealerBom $bom)
    {
        $bom->delete();

        return redirect()->route('dealer.bom.index')
            ->with('success', 'BOM deleted successfully!');
    }

    public function getBomItems(DealerBom $bom)
    {
        $items = $bom->items->map(function ($bomItem) {
            $hsn = 'N/A';

            // Get HSN from ItemMaster or KitMaster
            if ($bomItem->item_type === 'item') {
                $itemMaster = ItemMaster::find($bomItem->item_id);
                $hsn = $itemMaster?->hsn_code ?? 'N/A';
            } else {
                $kitMaster = KitMaster::find($bomItem->item_id);
                $hsn = $kitMaster?->hsn_code ?? 'N/A';
            }

            return [
                'id' => $bomItem->id,
                'item_id' => $bomItem->item_id,
                'item_name' => $bomItem->item_name,
                'item_type' => ucfirst($bomItem->item_type),
                'kit_id' => $bomItem->kit_id,
                'kit_name' => $bomItem->kit_name,
                'qty' => $bomItem->qty,
                'remark' => $bomItem->remark,
                'hsn_code' => $hsn,
            ];
        });

        return response()->json(['items' => $items]);
    }

    public function expandKit(Request $request, $kitId)
    {
        $qty = $request->get('qty', 1);

        try {
            $kit = KitMaster::findOrFail($kitId);
            $expandedItems = $kit->expandToItems($qty);

            return response()->json([
                'success' => true,
                'items' => $expandedItems,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function searchItems(Request $request)
    {
        $type = $request->get('type');
        $search = $request->get('search', '');

        \Log::info('searchItems called', ['type' => $type, 'search' => $search]);

        $items = collect([]);

        if ($type === 'item') {
            $query = ItemMaster::select('id', 'name', 'hsn_code');

            if (! empty($search)) {
                $query->where('name', 'like', "%{$search}%");
            }

            $items = $query->limit(50)->get()->map(function ($item) {
                return [
                    'id' => (int) $item->id,
                    'text' => $item->name.' (HSN: '.($item->hsn_code ?? 'N/A').')',
                ];
            });

            \Log::info('Items found: '.$items->count());
        } elseif ($type === 'kit') {
            $query = KitMaster::select('id', 'kit_name', 'hsn_code');

            if (! empty($search)) {
                $query->where('kit_name', 'like', "%{$search}%");
            }

            $items = $query->limit(50)->get()->map(function ($kit) {
                return [
                    'id' => (int) $kit->id,
                    'text' => $kit->kit_name.' (HSN: '.($kit->hsn_code ?? 'N/A').')',
                ];
            });

            \Log::info('Kits found: '.$items->count());
        }

        return response()->json($items->values());
    }

    private function generateBomNumber()
    {
        $latestBom = DealerBom::latest('id')->first();
        $nextNumber = ($latestBom ? (int) substr($latestBom->bom_number, -6) : 0) + 1;

        return 'BOM'.date('md').'-'.str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
