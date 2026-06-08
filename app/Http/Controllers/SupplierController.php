<?php

namespace App\Http\Controllers;

use App\Models\CityState;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class SupplierController extends Controller
{

        public function __construct()
    {
        $this->middleware('permission:Supplier-Index', ['only' => ['index']]);
        $this->middleware('permission:Supplier-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Supplier-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Supplier-View', ['only' => ['show']]);
        $this->middleware('permission:Supplier-Active', ['only' => ['restore']]);
        $this->middleware('permission:Supplier-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = Supplier::withTrashed()
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');      // latest first
           

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('name', function ($row) {
                        return '<strong>'.e($row->name).'</strong>';
                    })
                    ->addColumn('status', function ($row) {
                        return view('Supplier.status', [
                            'deleted_at' => $row->deleted_at,
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('Supplier.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at,
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action'])
                    ->make(true);
            }

            return view('Supplier.index');
        } catch (\Exception $e) {
            Log::error('Supplier Index Error: '.$e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load suppliers.'], 500);
            }

            return view('Supplier.index')->with('error', 'Unable to load suppliers.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // States nikalne ke liye aapki logic
        $states = CityState::select('state')
            ->distinct()
            ->orderBy('state', 'asc')
            ->get();

        return view('Supplier.create', compact('states'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|digits:10|unique:suppliers,mobile',
            'email' => 'nullable|email',
            'gst_no' => 'nullable|string|max:15',
            'pincode' => 'nullable|digits:6',
            'cp_name.*' => 'nullable|string|max:255', // Array validation for repeater
        ]);

        try {
            DB::beginTransaction();

            // 1. Create Supplier
            $supplier = Supplier::create($request->only([
                'name',
                'mobile',
                'email',
                'gst_no',
                'remarks',
                'address',
                'pincode',
                'state',
                'city',
            ]));

            // 2. Create Contact Persons (Repeater logic)
            if ($request->has('contact_name')) {
                foreach ($request->contact_name as $key => $name) {
                    if ($name) { // Sirf tabhi save karein jab name fill ho
                        $supplier->contactPersons()->create([
                            'contact_name' => $name,
                            'contact_mobile' => $request->contact_mobile[$key] ?? null,
                            'contact_email' => $request->contact_email[$key] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('supplier.index')->with('success', 'Supplier created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Supplier Store Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            // withTrashed() se deleted records bhi mil jayenge
            $supplier = Supplier::withTrashed()
                ->with(['contactPersons'])
                ->findOrFail($id);

            return view('Supplier.show', compact('supplier'));
        } catch (\Exception $e) {
            Log::error('Supplier Show Error: '.$e->getMessage());

            return redirect()->route('supplier.index')
                ->with('error', 'Supplier not found or database error.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        // 1. Get states list for dropdown
        $states = CityState::select('state')
            ->distinct()
            ->orderBy('state', 'asc')
            ->get();

        // 2. Fetch related contact persons into a separate variable
        // Isse blade mein loop chalana asaan ho jayega: @foreach($persons as $person)
        $persons = $supplier->contactPersons;

        return view('Supplier.edit', compact('supplier', 'states', 'persons'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        // Validation (Unique check skip for current ID)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|digits:10|unique:suppliers,mobile,'.$supplier->id,
            'email' => 'nullable|email',
            'gst_no' => 'nullable|string|max:15',
            'pincode' => 'nullable|digits:6',
            'contact_name.*' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // 1. Update Supplier Basic Info
            $supplier->update($request->only([
                'name',
                'mobile',
                'email',
                'gst_no',
                'remarks',
                'address',
                'pincode',
                'state',
                'city',
            ]));

            // 2. Update Contact Persons (Repeater logic: Delete and Re-insert is safest for simple repeaters)
            if ($request->has('contact_name')) {
                // Purane contacts delete karein
                $supplier->contactPersons()->delete();

                foreach ($request->contact_name as $key => $name) {
                    if ($name) {
                        $supplier->contactPersons()->create([
                            'contact_name' => $name,
                            'contact_mobile' => $request->contact_mobile[$key] ?? null,
                            'contact_email' => $request->contact_email[$key] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('supplier.index')->with('success', 'Supplier updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Supplier Update Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Update failed. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage (Soft Delete).
     */
    public function destroy(Supplier $supplier)
    {
        try {
            // Supplier delete karne se pehle check karein (Optional logic)
            $supplier->delete();

            return redirect()->route('supplier.index')
                ->with('success', 'Supplier Inactivated  successfully.');
        } catch (\Exception $e) {
            Log::error('Supplier Delete Error: '.$e->getMessage());

            return back()->with('error', 'Unable to delete supplier. Please try again.');
        }
    }

    /**
     * Restore the soft deleted resource.
     */
    public function restore($id)
    {
        try {
            // Trashed data ko find karke restore karna
            $supplier = Supplier::withTrashed()->findOrFail($id);
            $supplier->restore();

            return redirect()->route('supplier.index')
                ->with('success', 'Supplier Activated Successfully!');
        } catch (\Exception $e) {
            Log::error('Supplier Restore Error: '.$e->getMessage());

            return back()->with('error', 'Restore failed. Record might not exist.');
        }
    }
}
