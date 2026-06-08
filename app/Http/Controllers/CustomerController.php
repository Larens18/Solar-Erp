<?php

namespace App\Http\Controllers;

use App\Models\CityState;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Customer-Index', ['only' => ['index']]);
        $this->middleware('permission:Customer-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Customer-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Customer-View', ['only' => ['show']]);
        $this->middleware('permission:Customer-Active', ['only' => ['restore']]);
        $this->middleware('permission:Customer-Inactive', ['only' => ['destroy']]);
    }


    /**
     * Display a listing of the customers.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = Customer::withTrashed()
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');      // latest first

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('name', function ($row) {
                        return '<strong>' . e($row->name) . '</strong>';
                    })
                    ->addColumn('status', function ($row) {
                        return view('customer.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('customer.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action'])
                    ->make(true);
            }

            return view('customer.index');
        } catch (\Exception $e) {
            Log::error('Customer Index Error: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load customers.'], 500);
            }
            return view('customer.index')->with('error', 'Unable to load customers.');
        }
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        $states = CityState::select('state')
            ->distinct()
            ->orderBy('state', 'asc')
            ->get();

        return view('customer.create', compact('states'));
    }

    /**
     * Store a newly created customer.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|digits:10|unique:customers,mobile',
            'email' => 'nullable|email',
            'type' => 'required|in:Govt,Private,Other',
        ]);

        try {
            DB::beginTransaction();

            $customer = Customer::create($request->only([
                'name',
                'mobile',
                'email',
                'type',
                'gst_no',
                'remarks',
                'address',
                'pincode',
                'state',
                'city',
            ]));

            // Repeater Logic for Contact Persons
            if ($request->has('contact_name')) {
                foreach ($request->contact_name as $key => $name) {
                    if ($name) {
                        $customer->contactPersons()->create([
                            'contact_name' => $name,
                            'contact_mobile' => $request->contact_mobile[$key] ?? null,
                            'contact_email' => $request->contact_email[$key] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('customer.index')->with('success', 'Customer added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Customer Store Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Error while saving customer.');
        }
    }

    /**
     * Display the specified customer details.
     */
    public function show($id)
    {
        try {
            // Soft-deleted data fetch karne ke liye withTrashed use kiya
            $customer = Customer::withTrashed()
                ->with(['contactPersons'])
                ->findOrFail($id);

            return view('customer.show', compact('customer'));
        } catch (\Exception $e) {
            Log::error('Customer Show Error: '.$e->getMessage());

            return redirect()->route('customer.index')->with('error', 'Customer record not found.');
        }
    }

    /**
     * Show the form for editing the customer.
     */
    public function edit(Customer $customer)
    {
        $states = CityState::select('state')
            ->distinct()
            ->orderBy('state', 'asc')
            ->get();

        $persons = $customer->contactPersons; // Repeater ke liye alag variable

        return view('customer.edit', compact('customer', 'states', 'persons'));
    }

    /**
     * Update the customer record.
     */
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|digits:10|unique:customers,mobile,'.($customer->id ?? ''),
            'type' => 'required|in:Govt,Private,Other',
        ]);

        try {
            DB::beginTransaction();

            $customer->update($request->all());

            // Repeater Update: Delete old and insert new (Safest approach)
            if ($request->has('contact_name')) {
                $customer->contactPersons()->delete();
                foreach ($request->contact_name as $key => $name) {
                    if ($name) {
                        $customer->contactPersons()->create([
                            'contact_name' => $name,
                            'contact_mobile' => $request->contact_mobile[$key] ?? null,
                            'contact_email' => $request->contact_email[$key] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('customer.index')->with('success', 'Customer updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Customer Update Error: '.$e->getMessage());

            return back()->with('error', 'Update failed.');
        }
    }

    /**
     * Soft Delete the customer.
     */
    public function destroy(Customer $customer)
    {
        try {
            $customer->delete();

            return redirect()->route('customer.index')->with('success', 'Customer Inactivated Successfully!');
        } catch (\Exception $e) {
            Log::error('Customer Delete Error: '.$e->getMessage());

            return back()->with('error', 'Delete failed.');
        }
    }

    /**
     * Restore the soft deleted customer.
     */
    public function restore($id)
    {
        try {
            $customer = Customer::withTrashed()->findOrFail($id);
            $customer->restore();

            return redirect()->route('customer.index')->with('success', 'Customer Activated Successfully!');
        } catch (\Exception $e) {
            Log::error('Customer Restore Error: '.$e->getMessage());

            return back()->with('error', 'Restore failed.');
        }
    }
}
