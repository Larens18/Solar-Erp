<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;



use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:ItemCategory-Index', ['only' => ['index']]);
        $this->middleware('permission:ItemCategory-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:ItemCategory-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:ItemCategory-View', ['only' => ['show']]);
        $this->middleware('permission:ItemCategory-Active', ['only' => ['restore']]);
        $this->middleware('permission:ItemCategory-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Category::withTrashed()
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
                    ->editColumn('category_code', function ($row) {
                        return '<strong>' . $row->category_code . '</strong>';
                    })
                    ->editColumn('name', function ($row) {
                        return '<strong>' . $row->name . '</strong>';
                    })
                    ->addColumn('remark', function ($row) {
                        return nl2br(e(wordwrap($row->remark, 50, "\n", true)));
                    })
                    ->addColumn('creator', function ($row) {
                        $first = $row->creator->first_name ?? 'N/A';
                        $last = $row->creator->last_name ?? '';
                        return trim($first . ' ' . $last);
                    })
                    ->addColumn('created_date', function ($row) {
                        return $row->created_at ? $row->created_at->format('d M, Y | h:i A') : 'N/A';
                    })
                    ->addColumn('status', 'category.status')
                    ->addColumn('action', function ($row) {
                        $totalUsage = $row->total_items_count + $row->total_kit_items_count;
                        $activeUsage = $row->items_count + $row->kit_items_count;

                        return view('category.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at,
                            'total_usage' => $totalUsage,
                            'active_usage' => $activeUsage
                        ])->render();
                    })
                    ->rawColumns(['category_code', 'name', 'remark', 'status', 'action'])
                    ->make(true);
            }

            return view('category.index');
        } catch (\Exception $e) {
            Log::error("Category Index Error: " . $e->getMessage());
            return view('category.index')->with('error', 'Could not load categories.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validation
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'remark' => 'nullable|string|max:1000',
        ]);

        try {
            // 1. Name ko words mein split karo
            $words = explode(' ', trim($request->name));
            $prefix = '';

            if (count($words) > 1) {
                // Case: Double/Multiple words (Solar Panel -> SP)
                foreach ($words as $w) {
                    $prefix .= strtoupper(substr($w, 0, 1));
                }
            } else {
                // Case: Single word (Inverter -> INV)
                $prefix = strtoupper(substr($words[0], 0, 3));
            }

            // 2. Last ID nikal kar numeric part generate karo
            $lastCategory = Category::withTrashed()->latest('id')->first();
            $nextId = $lastCategory ? $lastCategory->id + 1 : 1;

            // 3. Final Code format karo (SOL0001)
            $categoryCode = $prefix . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            // Validation is automatically handled by BrandStoreRequest
            $category = Category::create([
                'name'   => $request->name,
                'category_code' => $categoryCode, // Auto generated code
                'created_by' => auth()->id(),
                'remark' => $request->remark,
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Category created successfully.',
                    'data' => $category,
                ]);
            }

            return redirect()->route('categories.index')
                ->with('success', 'Category created successfully.');
        } catch (\Exception $e) {
            Log::error("Category Creation Error: " . $e->getMessage());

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
        $category = Category::withTrashed()->findOrFail($id);
        $category->load('creator');
        return view('category.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): View
    {
        return view('category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        try {
            $category->update([
                'name'   => $request->name,
                'remark' => $request->remark,
            ]);

            return redirect()->route('categories.index')
                ->with('success', 'Category updated successfully.');
        } catch (\Exception $e) {
            Log::error("Category Update Error: " . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Update failed. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        try {
            // Block inactivation if used in active records dynamically
            if ($category->isUsedInAnyTransaction()) {
                return back()->with('msg', 'Cannot Inactivate: This Category is currently in use in transaction records.');
            }

            $category->delete();

            return redirect()->route('categories.index')
                ->with('success', 'Category moved to trash successfully.');
        } catch (\Exception $e) {
            Log::error("Category Deletion Error: " . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Unable to delete category. Please try again.');
        }
    }


    public function restore($id): RedirectResponse
    {
        try {
            // Soft deleted records ko find karke restore karna
            $category = Category::withTrashed()->findOrFail($id);
            $category->restore();

            return redirect()->back()->with('success', 'Category restored successfully.');
        } catch (\Exception $e) {
            Log::error("Category Restore Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Restoration failed.');
        }
    }

    // Permanent delete category (only if not used)
    public function forceDelete($id): RedirectResponse
    {
        try {
            $category = Category::withTrashed()->findOrFail($id);

            // Check dependencies dynamically
            if ($category->isUsedInAnyTransaction()) {
                return back()->with('error', 'Cannot delete permanently. This category is currently in use in transaction records.');
            }

            $category->forceDelete();
            return back()->with('success', 'Category deleted permanently.');
        } catch (\Exception $e) {
            Log::error("Category ForceDelete Error: " . $e->getMessage());
            return back()->with('error', 'Something went wrong while deleting.');
        }
    }
}
