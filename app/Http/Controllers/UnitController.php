<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Yajra\DataTables\Facades\DataTables;

class UnitController extends Controller
{

        public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:Unit-Index', ['only' => ['index']]);
        $this->middleware('permission:Unit-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Unit-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Unit-View', ['only' => ['show']]);
        $this->middleware('permission:Unit-Active', ['only' => ['restore']]);
        $this->middleware('permission:Unit-Inactive', ['only' => ['destroy']]);
    }

    // Fetch all units including soft deleted
    public function index(Request $request)
    {
        try {
            $query = Unit::withTrashed()
                ->withCount([
                    // Total Usage (including soft-deleted) - for Delete button rule
                    'items as total_items_count' => fn($q) => $q->withTrashed(),
                    'kitItems as total_kit_items_count', // KitItem has no soft delete
                    'enquiryItems as total_enquiry_items_count', // EnquiryItem has no soft delete
                    'quotationItems as total_quotation_items_count', // QuotationItem has no soft delete
                    
                    // Active Usage - for Inactive button rule
                    'items as items_count',
                    'kitItems',
                    'enquiryItems',
                    'quotationItems'
                ])
                ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
            ->orderBy('created_at', 'desc');

            if ($request->ajax()) {
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('name', function ($row) {
                        return '<strong>' . $row->name . '</strong>';
                    })
                    ->editColumn('code', function ($row) {
                        return $row->code;
                    })
                    ->editColumn('type', function ($row) {
                        return $row->type;
                    })
                    ->addColumn('decimal_allowed', function ($row) {
                        return $row->is_allowed ? 'Yes' : 'No';
                    })
                    ->addColumn('decimal', function ($row) {
                        return $row->decimal_point;
                    })
                    ->addColumn('status', 'units.status')
                    ->addColumn('action', function ($row) {
                        $totalUsage = $row->total_items_count + $row->total_kit_items_count + $row->total_enquiry_items_count + $row->total_quotation_items_count;
                        $activeUsage = $row->items_count + $row->kit_items_count + $row->enquiry_items_count + $row->quotation_items_count;

                        return view('units.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at,
                            'total_usage' => $totalUsage,
                            'active_usage' => $activeUsage
                        ])->render();
                    })
                    ->rawColumns(['name', 'decimal', 'status', 'action'])
                    ->make(true);
            }

            return view('units.index');
        } catch (\Exception $e) {
            Log::error('Unit Index: '.$e->getMessage());

            return back()->with('error', 'Error loading units.');
        }
    }

    public function create()
    {
        return view('units.create');
    }

    /**
     * Store new unit master record
     */
    public function store(Request $request)
    {
        // Validation with duplicate check
        $request->validate([
            'name' => 'required|string|unique:units,name',
            'code' => 'required|string',
            'type' => 'required',
            'is_allowed' => 'required|boolean',
        ]);

        try {
            $data = $request->all();

            // Backend safety: if allowed is NO, force decimal to 0
            if ($request->is_allowed == 0) {
                $data['decimal_point'] = 0;
            }

            $data['created_by'] = auth()->id(); // Auth user ID save ho rahi hai;
            Unit::create($data);

            return redirect()->route('units.index')->with('success', 'Unit master created successfully.');
        } catch (\Exception $e) {
            Log::error('Unit Store Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Something went wrong.');
        }
    }

    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    public function show($id)
    {
        try {
            // withTrashed() se inactive units bhi fetch ho jayengi
            $unit = Unit::withTrashed()->findOrFail($id);

            return view('units.show', compact('unit'));
        } catch (\Exception $e) {
            // Agar record nahi milta toh error handling
            return redirect()->route('units.index')
                ->with('error', 'Unit not found.');
        }
    }

    /**
     * Update unit master record
     */
    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'name' => 'required|string|unique:units,name,'.$unit->id,
        ]);

        try {
            $data = $request->all();
            if ($request->is_allowed == 0) {
                $data['decimal_point'] = 0;
            }

            $unit->update($data);

            return redirect()->route('units.index')->with('success', 'Unit updated.');
        } catch (\Exception $e) {
            Log::error('Unit Update Error: '.$e->getMessage());

            return back()->with('error', 'Update failed.');
        }
    }

    // Soft delete unit
    public function destroy(Unit $unit)
    {
        try {
            // Block inactivation if used in active records dynamically
            if ($unit->isUsedInAnyTransaction()) {
                return back()->with('msg', 'Cannot Inactivate: This Unit is currently in use in transaction records.');
            }

            $unit->delete();

            return back()->with('success', 'Unit deactivated.');
        } catch (\Exception $e) {
            Log::error('Unit Delete: '.$e->getMessage());

            return back()->with('error', 'Delete failed.');
        }
    }

    // Restore unit
    public function restore($id)
    {
        try {
            Unit::withTrashed()->findOrFail($id)->restore();

            return back()->with('success', 'Unit activated.');
        } catch (\Exception $e) {
            Log::error('Unit Restore: '.$e->getMessage());

            return back()->with('error', 'Restore failed.');
        }
    }

    // Permanent delete unit (only if not used)
    public function forceDelete($id)
    {
        try {
            $unit = Unit::withTrashed()->findOrFail($id);

            // Check dependencies dynamically
            if ($unit->isUsedInAnyTransaction()) {
                return back()->with('error', 'Cannot delete permanently. This unit is currently in use in transaction records.');
            }

            $unit->forceDelete();
            return back()->with('success', 'Unit deleted permanently.');
        } catch (\Exception $e) {
            Log::error("Unit ForceDelete Error: " . $e->getMessage());
            return back()->with('error', 'Something went wrong while deleting.');
        }
    }
}
