<?php

namespace App\Http\Controllers;

use App\Helpers\GetItemName;
use App\Helpers\InwardHelper;
use App\Helpers\StockTransactionHelper;
use App\Http\Requests\StoreInwardRequest;
use App\Http\Requests\UpdateInwardRequest;
use App\Models\Inward;
use App\Models\ItemMaster;
use App\Models\ItemStore;
use App\Models\Stock;
use App\Models\StockTransactions;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class InwardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inwards = Inward::with('supplier', 'unloadingSupervisor')
            ->orderByDesc('id')
            ->get();

        return view('inward.index', compact('inwards'));
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {

            $data = Inward::with([
                'supplier',
                'items',
                'createdBy',
                'unloadingSupervisor',
            ])
                ->latest();

            return DataTables::of($data)

                ->addIndexColumn()

                ->editColumn('inward_date', function ($row) {

                    return date('d-m-Y', strtotime($row->inward_date));
                })

                ->addColumn('supplier_name', function ($row) {

                    return $row->supplier->name ?? 'N/A';
                })

                ->addColumn('total_items', function ($row) {

                    return '
        <button 
            class="btn btn-sm btn-primary view-items"
            data-items=\''.json_encode($row->items).'\'>
            '.$row->items->count().' Items
        </button>
    ';
                })
                ->addColumn('total_qty', function ($row) {

                    return $row->items->sum('qty');
                })

                ->addColumn('created_by', function ($row) {

                    return ($row->createdBy->first_name ?? '').' '.
                        ($row->createdBy->last_name ?? '');
                })

                ->addColumn('supervisor', function ($row) {

                    return ($row->unloadingSupervisor->first_name ?? '').' '.
                        ($row->unloadingSupervisor->last_name ?? '');
                })
                ->addColumn('action', function ($row) {
                    return view('inward.action', [
                        'id' => $row->id,
                        'status' => $row->status,
                        'row' => $row,
                    ])->render();
                })
                ->rawColumns(['action', 'total_items'])

                ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::orderByDesc('id')->get();

        $users = User::with('roles')
            ->whereNot('user_type', 'dealer')
            ->get()
            ->map(function ($u) {
                $roles = $u->roles->pluck('name')->toArray();
                $isDealer = $u->user_type === 'dealer' || in_array('Dealer', $roles);
                $roleStr = $isDealer ? 'Dealer' : implode(', ', $roles);

                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'roles' => $roles,
                    'is_dealer' => $isDealer,
                    'display_name' => $u->name.($roleStr ? " ({$roleStr})" : ''),
                ];
            });
        $items = ItemMaster::where('status', 'active')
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

        return view('inward.create', compact('suppliers', 'users', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInwardRequest $request)
    {

        try {

            DB::beginTransaction();

            // Here you would typically create the Inward record and related records in the database
            // For example:

            $inward = Inward::create([
                'inward_number' => InwardHelper::inward_number(),
                'inward_date' => $request->inward_date,
                'supplier_id' => $request->supplier_id,
                'bill_no' => $request->bill_no,
                'bill_date' => $request->bill_date,
                'vehicle_number' => $request->vehicle_number,
                'unloading_supervisor' => $request->unloading_supervisor,
                'remarks' => $request->remarks ?? null,
                'created_by' => Auth::id(),
            ]);

            // Then you would loop through the items and create related records, e.g.:

            foreach ($request->items as $item) {
                $inward_item = $inward->items()->create([
                    //
                    // 'quantity' => $item['quantity'],
                    // 'purchase_price' => $item['purchase_price'],
                    // 'selling_price' => 0,
                    'inward_id' => $inward->id,
                    'item_id' => $item['item_id'],
                    'item_name' => GetItemName::getitemname($item['item_id'], 'item'),
                    'category' => $item['category'],
                    'brand' => $item['brand'],
                    'unit' => $item['unit'],
                    'hsn_code' => $item['hsn_code'],
                    'purchase_price' => $item['purchase_price'],
                    'qty' => $item['qty'],
                    'total_amount' => $item['total_amount'],
                    'remark' => $item['remark_item'] ?? null,
                ]);

                $opening_stock = [
                    'item_id' => $item['item_id'],
                    'item_name' => GetItemName::getitemname($item['item_id'], 'item'),
                    'item_category' => $item['category'],
                    'brand' => $item['brand'],
                    'unit' => $item['unit'],
                    'hsn_code' => $item['hsn_code'],
                    'gst' => 0,
                    'stock_entry_date' => $request->inward_date,
                    'opening_stock_qty' => $item['qty'],
                    'qty' => $item['qty'],
                    'purchase_price' => $item['purchase_price'],
                    // 'margin_percentage' => $request['margin_percentage'],
                    'selling_price' => '0',
                    'total_purchase_amount' => $item['purchase_price'],
                    'total_selling_amount' => 0,
                    'remarks' => $item['remark_item'] ?? null,
                    'inward_id' => $inward->id,
                    'inward_item_id' => $inward_item->id,
                ];

                $stock = Stock::create($opening_stock);
                $exist_item = ItemStore::where('item_id', $item['item_id'])->exists();
                if ($exist_item) {
                    $old_qty = ItemStore::where('item_id', $item['item_id'])->first();
                    $add_qty = $old_qty->available_qty + $item['qty'];

                    $transaction = [

                        'transaction_no' => StockTransactionHelper::transaction_no(),

                        'transaction_date' => $request->inward_date,

                        'item_id' => $item['item_id'],

                        'item_name' => GetItemName::getitemname($item['item_id'], 'item'),

                        'transaction_type' => 'Inward',

                        'qty' => $item['qty'],

                        'before_stock' => $old_qty->available_qty,

                        'after_stock' => $add_qty,

                        'purchase_price' => $item['purchase_price'],

                        'selling_price' => 0 ?? 0,

                        'created_by' => Auth::id(),

                        'remarks' => $item['remark_item'] ?? null,

                        'total_purchase_price' => 0,

                        'total_selling_price' => 0,

                        'stock_id' => $stock->id,
                        'operation' => 'addition',
                        'inward_id' => $inward->id,
                        'inward_item_id' => $inward_item->id,
                    ];
                    StockTransactions::create($transaction);

                    ItemStore::where('item_id', $item['item_id'])
                        ->update([
                            'available_qty' => $add_qty,
                        ]);
                } else {

                    $transaction = [
                        'transaction_no' => StockTransactionHelper::transaction_no(),
                        'transaction_date' => $request->inward_date,
                        'item_id' => $item['item_id'],
                        'item_name' => GetItemName::getitemname($item['item_id'], 'item'),
                        'transaction_type' => 'Inward',
                        'qty' => $item['qty'],
                        'before_stock' => '0',
                        'after_stock' => $item['qty'],
                        'purchase_price' => $item['purchase_price'],
                        'selling_price' => 0 ?? 0,
                        'created_by' => Auth::id(),
                        'remarks' => $item['remark_item'] ?? null,
                        'total_purchase_price' => 0,
                        'total_selling_price' => 0,
                        'stock_id' => $stock->id,
                        'operation' => 'addition',
                        'inward_id' => $inward->id,
                        'inward_item_id' => $inward_item->id,
                    ];
                    StockTransactions::create($transaction);

                    $item_store = [
                        'item_id' => $item['item_id'],
                        'item_name' => GetItemName::getitemname($item['item_id'], 'item'),
                        'category' => $item['category'],
                        'brand' => $item['brand'],
                        'unit' => $item['unit'],
                        'hsn' => $item['hsn_code'],
                        'available_qty' => $item['qty'],
                        'purchase_value' => $item['purchase_price'],
                        'selling_value' => 0 ?? 0,
                        'total_purchase_price' => 0,
                        'total_selling_price' => 0,
                        'inward_id' => $inward->id,
                        'inward_item_id' => $inward_item->id, ];

                    ItemStore::create($item_store);
                }
            }

            DB::commit();

            return redirect()->route('inward.index')->with('success', 'Inward created successfully.');
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::rollBack();
            Log::error('Inward Update Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Failed to Inward: '.$e->getMessage());

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Inward $inward)
    {
        $inward->load('supplier', 'items', 'createdBy', 'unloadingSupervisor');

        return view('inward.show', compact('inward'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inward $inward)
    {
        $suppliers = Supplier::orderByDesc('id')->get();

        $users = User::with('roles')
            ->whereNot('user_type', 'dealer')
            ->get()
            ->map(function ($u) {
                $roles = $u->roles->pluck('name')->toArray();
                $isDealer = $u->user_type === 'dealer' || in_array('Dealer', $roles);
                $roleStr = $isDealer ? 'Dealer' : implode(', ', $roles);

                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'roles' => $roles,
                    'is_dealer' => $isDealer,
                    'display_name' => $u->name.($roleStr ? " ({$roleStr})" : ''),
                ];
            });
        $items = ItemMaster::where('status', 'active')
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

        return view('inward.edit', compact('suppliers', 'users', 'items', 'inward'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInwardRequest $request, Inward $inward)
    {
        try {

            DB::beginTransaction();

            // Here you would typically create the Inward record and related records in the database
            // For example:
            $inwardrequest = [
                'inward_date' => $request->inward_date,
                'supplier_id' => $request->supplier_id,
                'bill_no' => $request->bill_no,
                'bill_date' => $request->bill_date,
                'vehicle_number' => $request->vehicle_number,
                'unloading_supervisor' => $request->unloading_supervisor,
                'remarks' => $request->remarks ?? null,
                'created_by' => Auth::id(),
            ];
            $inward->update($inwardrequest);
            $oldItems = $inward->items;

            foreach ($oldItems as $oldItem) {

                $store = ItemStore::where('item_id', $oldItem->item_id)->first();

                if ($store) {

                    $newQty = $store->available_qty - $oldItem->qty;

                    // NEGATIVE STOCK CHECK

                    if ($newQty < 0) {

                        DB::rollBack();

                        return back()->withInput()->with(
                            'error',
                            $oldItem->item_name.' stock cannot be negative.'
                        );
                    }

                    $store->update([
                        'available_qty' => $newQty,
                    ]);
                }
            }
            // Then you would loop through the items and create related records, e.g.:
            $inward->items()->delete();
            Stock::where('inward_id', $inward->id)->delete();
            StockTransactions::where('inward_id', $inward->id)->delete();

            foreach ($request->items as $item) {
                $inward_item = $inward->items()->create([
                    //
                    // 'quantity' => $item['quantity'],
                    // 'purchase_price' => $item['purchase_price'],
                    // 'selling_price' => 0,
                    'inward_id' => $inward->id,
                    'item_id' => $item['item_id'],
                    'item_name' => GetItemName::getitemname($item['item_id'], 'item'),
                    'category' => $item['category'],
                    'brand' => $item['brand'],
                    'unit' => $item['unit'],
                    'hsn_code' => $item['hsn_code'],
                    'purchase_price' => $item['purchase_price'],
                    'qty' => $item['qty'],
                    'total_amount' => $item['total_amount'],
                    'remark' => $item['remark_item'] ?? null,
                ]);

                $opening_stock = [
                    'item_id' => $item['item_id'],
                    'item_name' => GetItemName::getitemname($item['item_id'], 'item'),
                    'item_category' => $item['category'],
                    'brand' => $item['brand'],
                    'unit' => $item['unit'],
                    'hsn_code' => $item['hsn_code'],
                    'gst' => 0,
                    'stock_entry_date' => $request->inward_date,
                    'opening_stock_qty' => $item['qty'],
                    'qty' => $item['qty'],
                    'purchase_price' => $item['purchase_price'],
                    // 'margin_percentage' => $request['margin_percentage'],
                    'selling_price' => 0,
                    'total_purchase_amount' => $item['purchase_price'],
                    'total_selling_amount' => 0,
                    'remarks' => $item['remark_item'] ?? null,
                    'inward_id' => $inward->id,
                    'inward_item_id' => $inward_item->id,
                ];

                $stock = Stock::create($opening_stock);
                $exist_item = ItemStore::where('item_id', $item['item_id'])->exists();
                if ($exist_item) {
                    $old_qty = ItemStore::where('item_id', $item['item_id'])->first();
                    $add_qty = $old_qty->available_qty + $item['qty'];

                    $transaction = [

                        'transaction_no' => StockTransactionHelper::transaction_no(),

                        'transaction_date' => $request->inward_date,

                        'item_id' => $item['item_id'],

                        'item_name' => GetItemName::getitemname($item['item_id'], 'item'),

                        'transaction_type' => 'Inward',

                        'qty' => $item['qty'],

                        'before_stock' => $old_qty->available_qty,

                        'after_stock' => $add_qty,

                        'purchase_price' => $item['purchase_price'],

                        'selling_price' => 0,

                        'created_by' => Auth::id(),

                        'remarks' => $item['remark_item'] ?? null,

                        'total_purchase_price' => 0,

                        'total_selling_price' => 0,

                        'stock_id' => $stock->id,
                        'operation' => 'addition',
                        'inward_id' => $inward->id,
                        'inward_item_id' => $inward_item->id,
                    ];
                    StockTransactions::create($transaction);

                    ItemStore::where('item_id', $item['item_id'])
                        ->update([
                            'available_qty' => $add_qty,
                        ]);
                } else {

                    $transaction = [
                        'transaction_no' => StockTransactionHelper::transaction_no(),
                        'transaction_date' => $request->inward_date,
                        'item_id' => $item['item_id'],
                        'item_name' => GetItemName::getitemname($item['item_id'], 'item'),
                        'transaction_type' => 'Inward',
                        'qty' => $item['qty'],
                        'before_stock' => '0',
                        'after_stock' => $item['qty'],
                        'purchase_price' => $item['purchase_price'],
                        'selling_price' => 0,
                        'created_by' => Auth::id(),
                        'remarks' => $item['remark_item'] ?? null,
                        'total_purchase_price' => 0,
                        'total_selling_price' => 0,
                        'stock_id' => $stock->id,
                        'operation' => 'addition',
                        'inward_id' => $inward->id,
                        'inward_item_id' => $inward_item->id,
                    ];
                    StockTransactions::create($transaction);

                    $item_store = [
                        'item_id' => $item['item_id'],
                        'item_name' => GetItemName::getitemname($item['item_id'], 'item'),
                        'category' => $item['category'],
                        'brand' => $item['brand'],
                        'unit' => $item['unit'],
                        'hsn' => $item['hsn_code'],
                        'available_qty' => $item['qty'],
                        'purchase_value' => $item['purchase_price'],
                        'selling_value' => 0,
                        'total_purchase_price' => 0,
                        'total_selling_price' => 0,
                        'inward_id' => $inward->id,
                        'inward_item_id' => $inward_item->id, ];

                    ItemStore::create($item_store);
                }
            }
            DB::commit();

            return redirect()->route('inward.index')->with('success', 'Inward Updated successfully.');
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollBack();
            Log::error('Inward Update Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Failed to Inward: '.$e->getMessage());

        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inward $inward)
    {
        //
    }
}
