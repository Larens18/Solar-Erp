<?php

namespace App\Http\Controllers;

use App\Models\CityState;
use App\Models\Contractor;
use App\Models\Godown;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;

class GodownController extends Controller
{

        public function __construct()
    {
        $this->middleware('permission:Godown-Index', ['only' => ['index']]);
        $this->middleware('permission:Godown-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Godown-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Godown-View', ['only' => ['show']]);
        $this->middleware('permission:Godown-Active', ['only' => ['restore']]);
        $this->middleware('permission:Godown-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = Godown::with('contractor')->withTrashed()
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');       // latest first

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('name', function ($row) {
                        return '<strong>' . e($row->name) . '</strong>';
                    })
                    ->addColumn('contractor_name', function ($row) {
                        return $row->contractor ? e($row->contractor->name) : 'Direct';
                    })
                    ->addColumn('city', function ($row) {
                        return $row->city ? e($row->city) : 'N/A';
                    })
                    ->addColumn('state', function ($row) {
                        return $row->state ? e($row->state) : 'N/A';
                    })
                    ->addColumn('pincode', function ($row) {
                        return $row->pincode ? e($row->pincode) : 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return view('godown.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('godown.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action'])
                    ->make(true);
            }

            return view('godown.index');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Error fetching godowns: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Error fetching godowns: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        // Sirf wahi users fetch karein jo contractors hain
        $contractors = Contractor::get();
        $states = CityState::select('state')
            ->distinct()->get();
        return view('godown.create', compact('contractors', 'states'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $validated = $request->validate([
            'name'          => 'required|string|max:255|unique:godowns,name',
            'contractor_id' => 'required|exists:contractors,id',
            'address'       => 'nullable|string',
            'pincode'       => 'nullable|numeric|digits:6',
            'state'         => 'nullable|string',
            'city'          => 'nullable|string',
            'remark'        => 'nullable|string',
        ]);

        try {
            // Manually adding the authenticated user's ID
            $validated['created_by'] = auth()->id();

            Godown::create($validated);
            return redirect()->route('godowns.index')->with('success', 'Godown created successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $godown = Godown::with(['contractor', 'creator'])->withTrashed()->findOrFail($id);
            return view('godown.show', compact('godown'));
        } catch (\Exception $e) {
            return redirect()->route('godowns.index')->with('error', 'Godown not found.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            // Godown fetch karenge with contractor relation
            $godown = Godown::findOrFail($id);

            // Dropdowns ke liye data
            $contractors = Contractor::all();
            $states = CityState::select('state')
                ->distinct()->get();

            return view('godown.edit', compact('godown', 'contractors', 'states'));
        } catch (\Exception $e) {
            return redirect()->route('godowns.index')->with('error', 'Godown not found.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $godown = Godown::findOrFail($id);

        $validated = $request->validate([
            'name'          => 'required|string|max:255|unique:godowns,name,' . $id,
            'contractor_id' => 'required|exists:contractors,id',
            'address'       => 'nullable|string',
            'pincode'       => 'nullable|numeric|digits:6',
            'state'         => 'nullable|string',
            'city'          => 'nullable|string',
            'remark'        => 'nullable|string',
        ]);

        try {
            // Update the record
            $godown->update($validated);

            return redirect()->route('godowns.index')->with('success', 'Godown updated successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Update Error: ' . $e->getMessage());
        }
    }
    /**
     * Remove the specified resource (Soft Delete).
     */
    public function destroy(Godown $godown)
    {
        try {
            // Block inactivation if used anywhere dynamically
            if ($godown->isUsedInAnyTransaction()) {
                return back()->with('error', 'Cannot Inactivate: This Godown is currently in use in transaction records.');
            }

            $godown->delete();
            return back()->with('success', 'Godown deactivated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Restore the soft-deleted godown.
     */
    public function restore($id)
    {
        try {
            $godown = Godown::withTrashed()->findOrFail($id);
            $godown->restore();
            return back()->with('success', 'Godown activated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function forceDelete($id)
    {
        try {
            $godown = Godown::withTrashed()->findOrFail($id);

            // Check total historical usage dynamically
            if ($godown->isUsedInAnyTransaction()) {
                return back()->with('error', 'Cannot delete permanently. This Godown is currently in use in transaction records.');
            }

            $godown->forceDelete();
            return redirect()->route('godowns.index')->with('success', 'Godown deleted permanently.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
