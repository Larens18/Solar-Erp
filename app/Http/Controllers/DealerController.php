<?php

namespace App\Http\Controllers;

use App\Models\CityState;
use App\Models\State;
use App\Models\Dealer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class DealerController extends Controller
{

        public function __construct()
    {
        $this->middleware('permission:Tab-Dealer');
        $this->middleware('permission:DealerMaster-Index', ['only' => ['index']]);
        $this->middleware('permission:DealerMaster-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:DealerMaster-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:DealerMaster-View', ['only' => ['show']]);
        $this->middleware('permission:DealerMaster-Active', ['only' => ['restore']]);
        $this->middleware('permission:DealerMaster-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the customers.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $dealers = Dealer::withTrashed()
            ->with('contactPersons')
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');       // latest first
            return DataTables::of($dealers)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    return '<a href="'.route('dealer.show', $row->id).'" class="fw-bold text-primary">'.e($row->name).'</a>';
                })
                ->editColumn('email', function ($row) {
                    return $row->email ?? 'N/A';
                })
                ->editColumn('mobile', function ($row) {
                    return $row->mobile ?? 'N/A';
                })
                ->editColumn('gst_no', function ($row) {
                    return $row->gst_no ?? 'N/A';
                })
                ->editColumn('pan', function ($row) {
                    return $row->pan ?? 'N/A';
                })
                ->editColumn('city', function ($row) {
                    return $row->city ?? 'N/A';
                })
                ->editColumn('state', function ($row) {
                    return $row->state ?? 'N/A';
                })
                ->addColumn('status', function ($row) {
                    if ($row->deleted_at == null) {
                        return '<span class="badge rounded-pill bg-success-light text-success border border-success px-3">Active</span>';
                    } else {
                        return '<span class="badge rounded-pill bg-danger-light text-danger border border-danger px-3">Inactive</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    return view('dealer.actions', ['dealer' => $row])->render();
                })
                ->rawColumns(['name', 'status', 'action'])
                ->make(true);
        }

        return view('dealer.index');
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        $states = State::orderBy('name', 'asc')->get();

        return view('dealer.create', compact('states'));
    }

    /**
     * Store a newly created customer.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email',

            'mobile' => 'required|digits:10|unique:users,mobile|unique:dealers,mobile',

            'password' => 'required|min:6|confirmed',
            'pincode' => 'nullable|digits:6',

        ], [
            'email.unique' => 'This email already exists.',

            'mobile.unique' => 'This mobile number already exists.',

            'password.confirmed' => 'Password and Confirm Password do not match.',
            'pincode.digits' => 'Pincode must be Minimum 6 digits.',
        ]);
        try {
            DB::beginTransaction();

            $user_data = [
                'user_type' => 'dealer',
                'first_name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'password' => Hash::make($request->password),
            ];
            $user = User::create($user_data);

            $dealer_data = $request->only([
                'name',
                'mobile',
                'email',
                'type',
                'gst_no',
                'pan',
                'remarks',
                'address',
                'pincode',
                'state',
                'city',
            ]);

            // ADD USER ID
            $dealer_data['user_id'] = $user->id;

            $dealer = Dealer::create($dealer_data);

            // Repeater Logic for Contact Persons
            if ($request->has('contact_name')) {
                foreach ($request->contact_name as $key => $name) {
                    if ($name) {
                        $dealer->contactPersons()->create([
                            'contact_name' => $name,
                            'contact_mobile' => $request->contact_mobile[$key] ?? null,
                            'contact_email' => $request->contact_email[$key] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('dealer.index')->with('success', 'Dealer added successfully!');
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollBack();
            Log::error('Dealer Store Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Error while saving dealer.');
        }
    }

    /**
     * Display the specified dealer details.
     */
    public function show($id)
    {
        try {
            // Soft-deleted data fetch karne ke liye withTrashed use kiya
            $dealer = Dealer::withTrashed()
                ->with(['contactPersons'])
                ->findOrFail($id);

            return view('dealer.show', compact('dealer'));
        } catch (\Exception $e) {
            Log::error('Dealer Show Error: '.$e->getMessage());

            return redirect()->route('dealer.index')->with('error', 'Dealer record not found.');
        }
    }

    /**
     * Show the form for editing the dealer.
     */
    public function edit(Dealer $dealer)
    {
        $states = State::orderBy('name', 'asc')->get();

        $persons = $dealer->contactPersons; // Repeater ke liye alag variable

        return view('dealer.edit', compact('dealer', 'states', 'persons'));
    }

    /**
     * Update the dealer record.
     */
    public function update(Request $request, Dealer $dealer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|digits:10|unique:dealers,mobile,'.($dealer->id ?? ''),
            'pincode' => 'nullable|digits:6',
        ], [
            'pincode.digits' => 'Pincode must be Minimun 6 digits.',
        ]);

        try {
            DB::beginTransaction();

            $dealer->update($request->all());

            $user_data = [
                'user_type' => 'dealer',
                'first_name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'password' => Hash::make($request->password),
            ];
            User::where('id', $dealer->user_id)->update($user_data);

            // Repeater Update: Delete old and insert new (Safest approach)
            if ($request->has('contact_name')) {
                $dealer->contactPersons()->delete();
                foreach ($request->contact_name as $key => $name) {
                    if ($name) {
                        $dealer->contactPersons()->create([
                            'contact_name' => $name,
                            'contact_mobile' => $request->contact_mobile[$key] ?? null,
                            'contact_email' => $request->contact_email[$key] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('dealer.index')->with('success', 'Dealer Updated Successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Dealer Update Error: '.$e->getMessage());

            return back()->with('error', 'Update failed.');
        }
    }

    /**
     * Soft Delete the dealer.
     */
    public function destroy(Dealer $dealer)
    {
        try {
            $dealer->delete();

            return redirect()->route('dealer.index')->with('success', 'Dealer Inactivated Successfully.');
        } catch (\Exception $e) {
            Log::error('Dealer Delete Error: '.$e->getMessage());

            return back()->with('error', 'Delete failed.');
        }
    }

    /**
     * Restore the soft deleted dealer.
     */
    public function restore($id)
    {
        try {
            $dealer = Dealer::withTrashed()->findOrFail($id);
            $dealer->restore();

            return redirect()->route('dealer.index')->with('success', 'Dealer Activated Successfully.');
        } catch (\Exception $e) {
            Log::error('Dealer Restore Error: '.$e->getMessage());

            return back()->with('error', 'Restore failed.');
        }
    }
}
