<?php

namespace App\Http\Controllers;

use App\Models\CityState;
use App\Models\Warehouse; // Assumed Model Name
use App\Models\Employee;  // For Incharge Name dropdown
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Yajra\DataTables\Facades\DataTables;

class WarehouseController extends Controller
{

        public function __construct()
    {
        $this->middleware('permission:Warehouse-Index', ['only' => ['index']]);
        $this->middleware('permission:Warehouse-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Warehouse-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Warehouse-View', ['only' => ['show']]);
        $this->middleware('permission:Warehouse-Active', ['only' => ['restore']]);
        $this->middleware('permission:Warehouse-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the warehouses.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = Warehouse::withTrashed()->with('incharge')
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');       // latest first

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('name', function ($row) {
                        return '<strong>' . e($row->name) . '</strong>';
                    })
                    ->addColumn('incharge_name', function ($row) {
                        if ($row->incharge) {
                            return e($row->incharge->first_name) . ' ' . e($row->incharge->last_name);
                        }
                        return 'N/A';
                    })
                    ->editColumn('incharge_mobile_no', function ($row) {
                        return $row->incharge_mobile_no ? e($row->incharge_mobile_no) : 'N/A';
                    })
                    ->editColumn('gst_no', function ($row) {
                        return $row->gst_no ? e($row->gst_no) : 'N/A';
                    })
                    ->editColumn('pan', function ($row) {
                        return $row->pan ? e($row->pan) : 'N/A';
                    })
                    ->editColumn('city', function ($row) {
                        return $row->city ? e($row->city) : 'N/A';
                    })
                    ->editColumn('state', function ($row) {
                        return $row->state ? e($row->state) : 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return view('warehouse.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('warehouse.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action'])
                    ->make(true);
            }

            return view('warehouse.index');
        } catch (\Exception $e) {
            Log::error("Warehouse Index Error: " . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load warehouses.'], 500);
            }
            return back()->with('error', 'Could not load warehouses.');
        }
    }

    /**
     * Show the form for creating a new warehouse.
     */
    public function create()
    {
        try {
            $states = \App\Models\State::select('name', 'state_code', 'gst_state_code')
                ->orderBy('name', 'asc')
                ->get();

            // Fetch employees for the "Incharge Name" dropdown shown in your image
            $employees = User::select('id', 'first_name', 'last_name')->latest('id')->get();

            return view('warehouse.create', compact('states', 'employees'));
        } catch (\Exception $e) {
            Log::error("Warehouse Create Error: " . $e->getMessage());
            return redirect()->route('warehouse.index')->with('error', 'Required data not found.');
        }
    }

    /**
     * Store a newly created warehouse.
     */
    public function store(Request $request)
    {
        // 1. dd() ko hata dein taaki code aage badhe

        $request->validate([
            'name'        => 'required|string|max:255|unique:warehouses,name',
            'incharge_id' => 'required',
            // Request mein 'mobile' aa raha hai, isliye yahan 'mobile' likhein
            'mobile'      => 'required|digits:10|unique:warehouses,incharge_mobile_no',
            'city'        => 'required',
            'state'       => 'required',
            'pincode'     => 'required|digits:6',
            'gst_no'      => 'nullable|string|max:15',
            'pan'         => 'nullable|string|max:10',
        ]);

        try {
            DB::beginTransaction();

            Warehouse::create([
                'name'               => $request->name,
                'incharge_id'        => $request->incharge_id,
                // Database column 'incharge_mobile_no' hai, par value $request->mobile se uthayein
                'incharge_mobile_no' => $request->mobile,
                'gst_no'             => $request->gst_no,
                'pan'                => $request->pan,
                'address'            => $request->address,
                'city'               => $request->city,
                'state'              => $request->state,
                'pincode'            => $request->pincode,
                'remarks'            => $request->remarks,
                'created_by'         => auth()->id(),
            ]);

            DB::commit();
            return redirect()->route('warehouse.index')->with('success', 'Warehouse created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Warehouse Store Error: " . $e->getMessage());

            // Agar validation pass ho jaye par DB error aaye toh error message yahan dikhega
            return back()->withInput()->with('error', 'Failed to save: ' . $e->getMessage());
        }
    }

    /**
     * Display warehouse details.
     */
    public function show($id)
    {
        try {
            $warehouse = Warehouse::withTrashed()->with(['incharge', 'creator', 'stateDetails'])->findOrFail($id);
            return view('warehouse.show', compact('warehouse'));
        } catch (\Exception $e) {
            Log::error("Warehouse Show Error: " . $e->getMessage());
            return redirect()->route('warehouse.index')->with('error', 'Warehouse not found.');
        }
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        try {
            $warehouse = Warehouse::findOrFail($id);

            $states = \App\Models\State::select('name', 'state_code', 'gst_state_code')
                ->orderBy('name', 'asc')
                ->get();

            $employees = User::select('id', 'first_name', 'last_name')->get();

            return view('warehouse.edit', compact('warehouse', 'states', 'employees'));
        } catch (\Exception $e) {
            Log::error("Warehouse Edit Error: " . $e->getMessage());
            return redirect()->route('warehouse.index')->with('error', 'Edit failed: record not found.');
        }
    }

    /**
     * Update warehouse record.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'               => 'required|string|max:255|unique:warehouses,name,' . $id,
            'mobile' => 'required|digits:10|unique:warehouses,incharge_mobile_no,' . $id,
            'city'               => 'required',
            'state'              => 'required',
        ]);

        try {
            DB::beginTransaction();

            $warehouse = Warehouse::findOrFail($id);
            $warehouse->update($request->only([
                'name',
                'mobile',
                'gst_no',
                'pan',
                'address',
                'city',
                'state',
                'pincode',
                'remarks',
            ]));

            DB::commit();
            return redirect()->route('warehouse.index')->with('success', 'Warehouse updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Warehouse Update Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Update failed.');
        }
    }

    /**
     * Soft Delete warehouse.
     */
    public function destroy($id)
    {
        try {
            $warehouse = Warehouse::findOrFail($id);

            // Block inactivation if used anywhere dynamically
            if ($warehouse->isUsedInAnyTransaction()) {
                return redirect()->back()->with('error', 'Cannot Inactivate: This Warehouse is currently in use in transaction records.');
            }

            $warehouse->delete();
            return redirect()->route('warehouse.index')->with('success', 'Warehouse deactivated.');
        } catch (\Exception $e) {
            Log::error("Warehouse Delete Error: " . $e->getMessage());
            return back()->with('error', 'Deactivation failed.');
        }
    }

    /**
     * Restore warehouse.
     */
    public function restore($id)
    {
        try {
            $warehouse = Warehouse::withTrashed()->findOrFail($id);
            $warehouse->restore();
            return redirect()->route('warehouse.index')->with('success', 'Warehouse restored successfully!');
        } catch (\Exception $e) {
            Log::error("Warehouse Restore Error: " . $e->getMessage());
            return back()->with('error', 'Restore operation failed.');
        }
    }
}
