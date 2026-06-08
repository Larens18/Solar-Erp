<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandStoreRequest;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\BrandUpdateRequest;
use Illuminate\View\View;

use Yajra\DataTables\Facades\DataTables;

class BrandController extends Controller
{
        public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:Brand-Index', ['only' => ['index']]);
        $this->middleware('permission:Brand-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Brand-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Brand-View', ['only' => ['show']]);
        $this->middleware('permission:Brand-Active', ['only' => ['restore']]);
        $this->middleware('permission:Brand-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Brand::withTrashed()
                ->withCount([
                    // Total Usage (including soft-deleted) - for Delete button rule
                    'items as total_items_count' => fn($q) => $q->withTrashed(),
                    'kitItems as total_kit_items_count', // KitItem has no soft delete
                    
                    // Active Usage - for Inactive button rule
                    'items as items_count',
                    'kitItems'
                ])
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
            ->orderBy('created_at', 'desc');

            if ($request->ajax()) {
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('name', function ($row) {
                        return '<strong>' . $row->name . '</strong>';
                    })
                    ->editColumn('remark', function ($row) {
                        return $row->remark ?? 'N/A';
                    })
                    ->addColumn('creator', function ($row) {
                        $first = $row->creator->first_name ?? 'System';
                        $last = $row->creator->last_name ?? '';
                        return trim($first . ' ' . $last);
                    })
                    ->addColumn('created_date', function ($row) {
                        return $row->created_at->format('d M, Y | h:i A');
                    })
                    ->addColumn('status', 'brand.status')
                    ->addColumn('action', function ($row) {
                        $totalUsage = $row->total_items_count + $row->total_kit_items_count;
                        $activeUsage = $row->items_count + $row->kit_items_count;

                        return view('brand.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at,
                            'total_usage' => $totalUsage,
                            'active_usage' => $activeUsage
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action'])
                    ->make(true);
            }

            return view('brand.index');
        } catch (\Exception $e) {
            Log::error("Brand Index Error: " . $e->getMessage());
            return view('brand.index')->with('error', 'Could not load brands.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BrandStoreRequest $request)
    {
        try {
            // Validation is automatically handled by BrandStoreRequest
            $brand = Brand::create([
                'name'   => $request->name,
                'remark' => $request->remark,
                'created_by' => auth()->id(),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Brand created successfully.',
                    'data' => $brand,
                ]);
            }

            return redirect()->route('brands.index')
                ->with('success', 'Brand created successfully.');
        } catch (\Exception $e) {
            Log::error("Brand Creation Error: " . $e->getMessage());

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Something went wrong. Please try again.',
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $brand = Brand::withTrashed()->findOrFail($id);
        $brand->load('creator');
        return view('brand.show', compact('brand'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand): View
    {
        return view('brand.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BrandUpdateRequest $request, Brand $brand): RedirectResponse
    {
        try {
            $brand->update([
                'name'   => $request->name,
                'remark' => $request->remark,
            ]);

            return redirect()->route('brands.index')
                ->with('success', 'Brand updated successfully.');
        } catch (\Exception $e) {
            Log::error("Brand Update Error: " . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Update failed. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand): RedirectResponse
    {
        try {
            // Block inactivation if used in active records dynamically
            if ($brand->isUsedInAnyTransaction()) {
                return back()->with('msg', 'Cannot Inactivate: This Brand is currently in use in transaction records.');
            }

            $brand->delete();

            return redirect()->route('brands.index')
                ->with('success', 'Brand moved to trash successfully.');
        } catch (\Exception $e) {
            Log::error("Brand Deletion Error: " . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Unable to delete brand. Please try again.');
        }
    }


    public function restore($id): RedirectResponse
    {
        try {
            // Soft deleted records ko find karke restore karna
            $brand = Brand::withTrashed()->findOrFail($id);
            $brand->restore();

            return redirect()->back()->with('success', 'Brand restored successfully.');
        } catch (\Exception $e) {
            Log::error("Brand Restore Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Restoration failed.');
        }
    }

    // Permanent delete brand (only if not used)
    public function forceDelete($id): RedirectResponse
    {
        try {
            $brand = Brand::withTrashed()->findOrFail($id);

            // Check dependencies dynamically
            if ($brand->isUsedInAnyTransaction()) {
                return back()->with('error', 'Cannot delete permanently. This brand is currently in use in transaction records.');
            }

            $brand->forceDelete();
            return back()->with('success', 'Brand deleted permanently.');
        } catch (\Exception $e) {
            Log::error("Brand ForceDelete Error: " . $e->getMessage());
            return back()->with('error', 'Something went wrong while deleting.');
        }
    }
}
