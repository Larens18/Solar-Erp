<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\HsnMaster;
// use App\Models\ItemKitPriceMaster;
use App\Models\ItemMaster;
use App\Models\Unit;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class ItemMasterController extends Controller
{

        public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:ItemMaster-Index', ['only' => ['index']]);
        $this->middleware('permission:ItemMaster-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:ItemMaster-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:ItemMaster-View', ['only' => ['show']]);
        $this->middleware('permission:ItemMaster-Active', ['only' => ['restore']]);
        $this->middleware('permission:ItemMaster-Inactive', ['only' => ['destroy']]);
    }

    // public function index()
    // {
    //     // Eager loading to avoid N+1 issues
    //     $items = ItemMaster::with(['category', 'brand', 'unit'])
    //         ->withCount([
    //             // Total Usage (including soft-deleted) - for Delete button rule
    //             'kitItems as total_kit_items_count', // KitItem has no soft delete
    //             'enquiryItems as total_enquiry_items_count', // EnquiryItem has no soft delete
    //             'quotationItems as total_quotation_items_count', // QuotationItem has no soft delete

    //             // Active Usage - for Inactive button rule
    //             'kitItems',
    //             'enquiryItems',
    //             'quotationItems',
    //         ])
    //         ->withTrashed()
    //         ->latest('id')
    //         ->get();

    //     return view('item_master.index', compact('items'));
    // }

    // for yazara datatable

    public function index(Request $request)
    {
        if ($request->ajax()) {
            // Yajra server-side query with eager loaded relations
            $query = ItemMaster::with(['category', 'brand', 'unit'])
                ->withCount([
                    // Total Usage - Delete button logic के लिए
                    'kitItems as total_kit_items_count',
                    'enquiryItems as total_enquiry_items_count',
                    'quotationItems as total_quotation_items_count',
                    // Active Usage - Inactive button logic के लिए
                    'kitItems',
                    'enquiryItems',
                    'quotationItems',
                ])
                ->withTrashed()
                ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');

            return DataTables::of($query)
                ->addIndexColumn() // Auto-generate S.No (DT_RowIndex)
                ->addColumn('category', function ($row) {
                    return $row->category->name ?? 'N/A';
                })
                ->filterColumn('category', function ($query, $keyword) {
                    $query->whereHas('category', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->addColumn('brand', function ($row) {
                    return $row->brand->name ?? 'N/A';
                })
                ->filterColumn('brand', function ($query, $keyword) {
                    $query->whereHas('brand', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->addColumn('unit', function ($row) {
                    return $row->unit->name ?? 'N/A';
                })
                ->filterColumn('unit', function ($query, $keyword) {
                    $query->whereHas('unit', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->addColumn('purchase_price', function ($row) {
                    return $row->purchase_price ?? 'N/A';
                })
                ->filterColumn('purchase_price', function ($query, $keyword) {
                    $query->where('purchase_price', 'like', "%{$keyword}%");
                })
                ->addColumn('selling_price', function ($row) {
                    return $row->selling_price ?? 'N/A';
                })
                ->filterColumn('selling_price', function ($query, $keyword) {
                    $query->where('selling_price', 'like', "%{$keyword}%");
                })
                ->addColumn('status', function ($row) {
                    if ($row->deleted_at == null) {
                        return '<span class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>';
                    } else {
                        return '<span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>';
                    }
                })
                ->addColumn('action', 'item_master.actions')
                ->rawColumns(['status', 'action']) // Tell Yajra to render HTML tags instead of escaping them
                ->make(true);
        }

        // Return empty view on normal page load (Saves load time and memory!)
        return view('item_master.index');
    }

    public function create()
    {
        $categories = Category::latest('id')->get();
        $brands = Brand::latest('id')->get();
        $units = Unit::latest('id')->get();
        $hsn_masters = HsnMaster::select('hsn_code')->distinct()->get();

        return view('item_master.create', compact('categories', 'brands', 'units', 'hsn_masters'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:item_masters,name',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
            'hsn_code' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
            'gst_percent' => 'nullable|string',
            'effective_date' => 'nullable|string',
            'purchase_price' => 'required|string',
            'selling_price' => 'required|string',
            'margin_percentage' => 'required|string',

        ]);

        try {
            $item = ItemMaster::create($validated);
            // $data = [
            //     'item_id' => $item->id,
            //     'selling_price' => $request->selling_price,
            //     'purchase_price' => $request->purchase_price,
            //     'margin_percentage' => $request->margin_percentage,
            // ];
            // ItemKitPriceMaster::create($data);

            return redirect()->route('item-master.index')
                ->with('success', 'Item created successfully.');
        } catch (Exception $e) {
            Log::error('Item Store Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Something went wrong!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        try {
            // withTrashed use kiya hai taaki inactive items bhi view ho sakein
            $item = ItemMaster::withTrashed()
                ->with(['category', 'brand', 'unit'])
                ->findOrFail($id);

            return view('item_master.show', compact('item'));
        } catch (Exception $e) {
            Log::error('Item Show Error: '.$e->getMessage());

            return redirect()->route('item-master.index')->with('error', 'Item not found!');
        }
    }

    public function edit(int $id)
    {
        try {
            $item = ItemMaster::findOrFail($id);
            $categories = Category::latest('id')->get();
            $brands = Brand::latest('id')->get();
            $units = Unit::latest('id')->get();
            $hsnCodes = HsnMaster::latest('id')->get();

            // dd($id);
            // dd($hsnCodes);
            //  return view('item_master.show', compact('item'));
            return view('item_master.edit', compact('item', 'categories', 'brands', 'units', 'hsnCodes'));
        } catch (Exception $e) {
            Log::error('Item Edit Error: '.$e->getMessage());

            return redirect()->route('item-master.index')->with('error', 'Item not found!');
        }
    }

    public function update(Request $request, int $id)
    {
        // dd($request);
        $validated = $request->validate([
            // unique check skip karega current ID ke liye
            'name' => "required|string|max:255|unique:item_masters,name,{$id}",
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
            'hsn_code' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
            'gst_percent' => 'nullable|string',
            'effective_date' => 'nullable|string',
            'purchase_price' => 'required|string',
            'selling_price' => 'required|string',
            'margin_percentage' => 'required|string',
        ]);

        try {
            $item = ItemMaster::findOrFail($id);
            $item->update($validated);

            // $data = [
            //     'selling_price' => $request->selling_price,
            //     'purchase_price' => $request->purchase_price,
            //     'margin_percentage' => $request->margin_percentage,
            // ];
            // ItemKitPriceMaster::where('item_id', $id)->update($data);

            return redirect()->route('item-master.index')
                ->with('success', 'Item updated successfully.');
        } catch (Exception $e) {
            Log::error('Item Update Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Something went wrong while updating!');
        }
    }

    public function updatePrice(Request $request, int $id)
    {
        $validated = $request->validate([
            'purchase_price' => 'required|string',
            'selling_price' => 'required|string',
            'margin_percentage' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        try {
            $item = ItemMaster::findOrFail($id);
            $item->update($validated);

            return redirect()->route('item-master.index')
                ->with('success', 'Item Price updated successfully.');
        } catch (Exception $e) {
            Log::error('Item Price Update Error: '.$e->getMessage());

            return back()->with('error', 'Something went wrong while updating price!');
        }
    }

    /**
     * Remove the specified resource (Soft Delete).
     */
    public function destroy(int $id)
    {
        try {
            $item = ItemMaster::findOrFail($id);

            // Block inactivation ONLY if the item is used in an ACTIVE Kit
            $usedInActiveKit = \Illuminate\Support\Facades\DB::table('kit_items')
                ->join('kit_masters', 'kit_items.kit_id', '=', 'kit_masters.id')
                ->where('kit_items.item_id', $item->id)
                ->whereNull('kit_masters.deleted_at')
                ->exists();

            if ($usedInActiveKit) {
                return back()->with('msg', 'Cannot Inactivate: This Item is currently used in an Active Kit. Please inactivate the kit first.');
            }
            $item->delete();

            return back()->with('success', 'Item deactivated successfully.');
        } catch (Exception $e) {
            Log::error('Item Deactivate Error: '.$e->getMessage());

            return back()->with('error', 'Error: Something went wrong while deactivating.');
        }
    }

    /**
     * Restore the soft-deleted item.
     */
    public function restore(int $id)
    {
        try {
            $item = ItemMaster::withTrashed()->findOrFail($id);
            $item->restore();

            return back()->with('success', 'Item activated successfully.');
        } catch (Exception $e) {
            Log::error('Item Activate Error: '.$e->getMessage());

            return back()->with('error', 'Error: Something went wrong while activating.');
        }
    }

    /**
     * Permanent Delete the item.
     */
    public function forceDelete(int $id)
    {
        try {
            $item = ItemMaster::withTrashed()->findOrFail($id);

            // Check dependencies dynamically
            if ($item->isUsedInAnyTransaction()) {
                return back()->with('error', 'Cannot delete permanently. This item is currently in use in transaction records.');
            }

            $item->forceDelete();

            return back()->with('success', 'Item deleted permanently.');
        } catch (Exception $e) {
            Log::error('Item ForceDelete Error: '.$e->getMessage());

            return back()->with('error', 'Error: Something went wrong while deleting.');
        }
    }

    public function getHsnGst($hsn_code)
    {
        $today = date('Y-m-d');

        $hsn = HsnMaster::where('hsn_code', $hsn_code)
            ->whereDate('effective_date', '<=', $today)
            ->orderBy('effective_date', 'desc')
            ->first();

        if ($hsn) {

            return response()->json([
                'status' => true,
                'gst' => $hsn->gst,
                'effective_date' => 'Effective From : '.date('d-M-Y', strtotime($hsn->effective_date)),
                'effective_date_h' => date('d-M-Y', strtotime($hsn->effective_date)),
            ]);
        }

        return response()->json([
            'status' => false,
            'gst' => '',
            'effective_date' => '',
        ]);
    }
}
