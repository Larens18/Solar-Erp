<?php

namespace App\Http\Controllers;

use App\Exports\KitMasterExport;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HsnMaster;
// use App\Models\ItemKitPriceMaster;
use App\Models\ItemMaster;
use App\Models\KitItem;
use App\Models\KitMaster;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class KitMasterController extends Controller
{

        public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:KitMaster-Index', ['only' => ['index']]);
        $this->middleware('permission:KitMaster-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:KitMaster-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:KitMaster-View', ['only' => ['show']]);
        $this->middleware('permission:KitMaster-Active', ['only' => ['restore']]);
        $this->middleware('permission:KitMaster-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = KitMaster::with(['items.category', 'items.item', 'items.brand', 'items.unit'])
            ->withCount([
                // Total Usage (including soft-deleted) - for Delete button rule
                'enquiryItems as total_enquiry_count', // EnquiryItem has no soft delete
                'quotationItems as total_quotation_count', // QuotationItem has no soft delete

                // Active Usage - for Inactive button rule
                'enquiryItems',
                'quotationItems',
            ])
            ->withTrashed()
           ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
            ->orderBy('created_at', 'desc');
        if ($request->ajax()) {
            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('status', function ($kit) {
                    if ($kit->deleted_at == null) {
                        return '<span class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>';
                    } else {
                        return '<span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>';
                    }
                })
                ->addColumn('total_items', function ($kit) {
                    return '<a href="javascript:void(0)" class="badge border-primary border text-primary view-kit-items" data-id="'.$kit->id.'" data-name="'.htmlspecialchars($kit->kit_name).'">'.$kit->items->count().'</a>';
                })
                ->addColumn('purchase_price', function ($kit) {
                    return $kit->purchase_price ?? '0.00';
                })
                ->addColumn('selling_price', function ($kit) {
                    return $kit->selling_price ?? '0.00';
                })
                ->addColumn('action', function ($kit) {
                    return view('kit.actions', [
                        'id' => $kit->id,
                        'purchase_price' => $kit->purchase_price ?? '0.00',
                        'selling_price' => $kit->selling_price ?? '0.00',
                        'kit_price' => $kit->kit_price,
                        'remark' => $kit->remark,
                        'deleted_at' => $kit->deleted_at,
                        'total_enquiry_count' => $kit->total_enquiry_count,
                        'total_quotation_count' => $kit->total_quotation_count,
                        'enquiry_items_count' => $kit->enquiry_items_count,
                        'quotation_items_count' => $kit->quotation_items_count,
                    ]);
                })
                ->rawColumns(['status', 'total_items', 'action'])
                ->make(true);
        }

        return view('kit.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        $units = Unit::all();

        // 🔥 RELATION BASED (NO JOIN)
        $items = ItemMaster::with(['category', 'brand', 'unit'])->get()
            ->sortBy(function ($item) {
                return ($item->category->name ?? '').'|'.
                    ($item->brand->name ?? '').'|'.
                    $item->name;
            })->values();

        $hsn_masters = HsnMaster::select('hsn_code')->distinct()->get();

        // Kits that can be nested inside this new kit (sub-kits).
        $kits = KitMaster::orderBy('kit_name')->get(['id', 'kit_name']);

        return view('kit.create', compact('hsn_masters', 'categories', 'brands', 'units', 'items', 'kits'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1) Basic validationd

        // dd($request->all());
        $request->validate([
            'kit_name' => 'required|string|max:255|unique:kit_masters,kit_name',
            'capacity' => 'required',
            'gst_percent' => 'required',
            'category_id' => 'nullable|array',
            'category_id.*.item_id' => 'nullable',
            'category_id.*.category_id' => 'nullable',
            'category_id.*.brand_id' => 'nullable',
            'category_id.*.unit_id' => 'nullable',
            'category_id.*.qty' => 'nullable',
            'sub_kits' => 'nullable|array',
            'sub_kits.*.kit_id' => 'nullable|exists:kit_masters,id',
            'sub_kits.*.qty' => 'nullable|numeric|min:0',
            'qty' => 'nullable',
            'unit_id' => 'nullable',
            'remark' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // 2) Save parent
            $kit = KitMaster::create([
                'kit_name' => $request->kit_name,
                'capacity' => $request->capacity,
                'description' => $request->description,
                'hsn_code' => $request->hsn_code,
                'purchase_price' => $request->purchase_price,
                'selling_price' => $request->selling_price,
                'kit_price' => $request->kit_price,
                'qty' => $request->qty,
                'unit_id' => $request->unit_id,
                'remark' => $request->remark,
                'gst_percent' => $request->gst_percent,
            ]);

            // 3) Save item children (from items[])
            foreach ((array) $request->category_id as $row) {

                // safety: skip empty rows
                if (empty($row['item_id'])) {
                    continue;
                }

                KitItem::create([
                    'kit_id' => $kit->id,
                    'category_id' => $row['category_id'] ?? null,
                    'item_id' => $row['item_id'],
                    'brand_id' => $row['brand_id'] ?? null,
                    'unit_id' => $row['unit_id'] ?? null,
                    'qty' => $row['qty'] ?? 1,
                    'remark' => $row['remark'] ?? null,
                    'purchaseprice' => $row['purchaseprice'] ?? null,
                    'sellingprice' => $row['sellingprice'] ?? null,
                ]);
            }

            // 3b) Save sub-kit children (kit-inside-kit). These rows carry a
            // child_kit_id instead of item_id.
            foreach ((array) $request->input('sub_kits', []) as $row) {
                if (empty($row['kit_id'])) {
                    continue;
                }
                // Don't let a kit reference itself.
                if ((int) $row['kit_id'] === (int) $kit->id) {
                    continue;
                }

                $childKit = KitMaster::find($row['kit_id']);

                KitItem::create([
                    'kit_id' => $kit->id,
                    'child_kit_id' => $row['kit_id'],
                    'qty' => $row['qty'] ?? 1,
                    'purchaseprice' => $childKit ? $childKit->purchase_price : null,
                    'sellingprice' => $childKit ? $childKit->selling_price : null,
                    'remark' => $row['remark'] ?? null,
                ]);
            }

            // $data = [
            //     'kit_id' => $kit->id,
            //     'selling_price' => $request->selling_price,
            //     'purchase_price' => $request->purchase_price,
            // ];
            // ItemKitPriceMaster::create($data);
            DB::commit();

            return redirect()->route('kit-master.index')
                ->with('success', 'Kit Created Successfully');
        } catch (\Throwable $e) {
            dd($e->getMessage());
            DB::rollBack();

            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $kit = KitMaster::withTrashed()->with(['items.item', 'items.category', 'items.brand', 'items.unit', 'items.childKit.unit'])->findOrFail($id);

        if ($request->ajax()) {
            return response()->json($kit);
        }

        return view('kit.show', compact('kit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kit = KitMaster::with(['items'])->findOrFail($id);

        $categories = Category::all();
        $brands = Brand::all();
        $units = Unit::all();

        $items = ItemMaster::with(['category', 'brand', 'unit'])->get()
            ->sortBy(function ($item) {
                return ($item->category->name ?? '').'|'.
                    ($item->brand->name ?? '').'|'.
                    $item->name;
            })->values();
        $hsn_masters = HsnMaster::select('hsn_code')->distinct()->get();

        // Kits that can be nested inside this kit (sub-kits), excluding this kit itself to prevent self-nesting
        $kits = KitMaster::where('id', '!=', $id)->orderBy('kit_name')->get(['id', 'kit_name']);

        return view('kit.edit', compact('hsn_masters', 'kit', 'categories', 'brands', 'units', 'items', 'kits'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $request->validate([
            'capacity' => 'required',
            'category_id' => 'nullable|array',
            'category_id.*.category_id' => 'nullable',
            'category_id.*.item_id' => 'nullable',
            'category_id.*.brand_id' => 'nullable',
            'category_id.*.unit_id' => 'nullable',
            'category_id.*.qty' => 'nullable',
            'sub_kits' => 'nullable|array',
            'sub_kits.*.kit_id' => 'nullable|exists:kit_masters,id',
            'sub_kits.*.qty' => 'nullable|numeric|min:0',
            'qty' => 'nullable',
            'unit_id' => 'nullable',
            'remark' => 'nullable|string',
        ]);
        $request->validate([
            'kit_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kit_masters', 'kit_name')->ignore($id),
            ],
        ], [
            'kit_name.unique' => 'This Kit Name already exists.',
        ]);
        DB::beginTransaction();

        try {

            $kit = KitMaster::findOrFail($id);

            // ✅ Update Parent
            $kit->update([
                'kit_name' => $request->kit_name,
                'capacity' => $request->capacity,
                'description' => $request->description,
                'hsn_code' => $request->hsn_code,
                'purchase_price' => $request->purchase_price,
                'selling_price' => $request->selling_price,
                'kit_price' => $request->kit_price,
                'qty' => $request->qty,
                'unit_id' => $request->unit_id,
                'remark' => $request->remark,
                'gst_percent' => $request->gst_percent,
            ]);

            // ✅ Clear existing items and sub-kits before re-inserting
            KitItem::where('kit_id', $kit->id)->delete();

            // ✅ Insert items (Match store logic)
            foreach ((array) $request->category_id as $row) {

                if (empty($row['item_id'])) {
                    continue;
                }

                KitItem::create([
                    'kit_id' => $kit->id,
                    'category_id' => $row['category_id'] ?? null,
                    'item_id' => $row['item_id'],
                    'brand_id' => $row['brand_id'] ?? null,
                    'unit_id' => $row['unit_id'] ?? null,
                    'qty' => $row['qty'] ?? 1,
                    'remark' => $row['remark'] ?? null,
                    'purchaseprice' => $row['purchaseprice'] ?? null,
                    'sellingprice' => $row['sellingprice'] ?? null,
                ]);
            }

            // ✅ Insert sub-kit children
            foreach ((array) $request->input('sub_kits', []) as $row) {
                if (empty($row['kit_id'])) {
                    continue;
                }
                // Don't let a kit reference itself.
                if ((int) $row['kit_id'] === (int) $kit->id) {
                    continue;
                }

                $childKit = KitMaster::find($row['kit_id']);

                KitItem::create([
                    'kit_id'       => $kit->id,
                    'child_kit_id' => $row['kit_id'],
                    'qty'          => $row['qty'] ?? 1,
                    'purchaseprice' => $childKit ? $childKit->purchase_price : null,
                    'sellingprice'  => $childKit ? $childKit->selling_price : null,
                    'remark'       => $row['remark'] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('kit-master.index')->with('success', 'Kit Updated Successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollback();

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $kit = KitMaster::findOrFail($id);
            $kit->delete();

            return back()->with('success', 'Kit Deactivated Successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: '.$e->getMessage());
        }
    }

    /**
     * Restore the soft-deleted kit.
     */
    public function restore(string $id)
    {
        try {
            $kit = KitMaster::withTrashed()->findOrFail($id);

            // Check if any associated item is inactive
            $inactiveItems = $kit->items()->whereHas('item', function($q) {
                $q->whereNotNull('item_masters.deleted_at');
            })->with('item')->get();

            if ($inactiveItems->isNotEmpty()) {
                $itemNames = $inactiveItems->map(fn($ki) => $ki->item->name ?? 'Unknown')->implode(', ');
                return back()->with('error', 'Cannot Activate: This Kit contains Inactive Item(s) (' . $itemNames . '). Please activate them first.');
            }

            $kit->restore();

            return back()->with('success', 'Kit Activated Successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: '.$e->getMessage());
        }
    }

    /**
     * Permanent Delete the kit.
     */
    public function forceDelete(string $id)
    {
        try {
            $kit = KitMaster::withTrashed()->findOrFail($id);

            // Check dependencies
            if ($kit->enquiryItems()->exists() || $kit->quotationItems()->exists()) {
                return back()->with('error', 'Cannot delete permanently. This Kit is already in use in Enquiries or Quotations.');
            }

            $kit->forceDelete();

            return back()->with('success', 'Kit Deleted Permanently');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: '.$e->getMessage());
        }
    }

    /**
     * Export Kits to Excel.
     */
    public function exportExcel()
    {
        return Excel::download(new KitMasterExport, 'Kit_Master_Details.xlsx');
    }

    public function get_itemkitpricemaster($id)
    {
        // Old Code: $item_details = ItemKitPriceMaster::where('item_id', $id)->first();
        // New Code: Fetch directly from ItemMaster table
        $item_details = ItemMaster::find($id);

        if (! $item_details) {
            return response()->json([
                'selling_price' => '',
                'purchase_price' => '',
            ]);
        }

        return response()->json([
            'selling_price' => $item_details->selling_price,
            'purchase_price' => $item_details->purchase_price,
        ]);
    }

    public function updatePrice(Request $request, int $id)
    {
        $request->validate([
            'purchase_price' => 'required',
            'selling_price' => 'required',
            'kit_price' => 'required',
            'remark' => 'nullable|string',
        ]);

        try {
            $kit = KitMaster::findOrFail($id);

            // Update only KitMaster table
            $kit->update([
                'purchase_price' => $request->purchase_price,
                'selling_price' => $request->selling_price,
                'kit_price' => $request->kit_price,
                'remark' => $request->remark,
            ]);

            return redirect()->route('kit-master.index')
                ->with('success', 'Kit Price updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: '.$e->getMessage());
        }
    }
}
