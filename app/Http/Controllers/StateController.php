<?php

namespace App\Http\Controllers;

use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Yajra\DataTables\Facades\DataTables;

class StateController extends Controller
{

        public function __construct()
    {
        $this->middleware('permission:State-Index', ['only' => ['index']]);
        $this->middleware('permission:State-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:State-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:State-View', ['only' => ['show']]);
        $this->middleware('permission:State-Active', ['only' => ['restore']]);
        $this->middleware('permission:State-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = State::withTrashed()
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');       // latest first

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('country', function ($row) {
                        return $row->country ? e($row->country) : 'N/A';
                    })
                    ->editColumn('name', function ($row) {
                        return '<strong>' . e($row->name) . '</strong>';
                    })
                    ->editColumn('state_code', function ($row) {
                        return $row->state_code ? e($row->state_code) : 'N/A';
                    })
                    ->editColumn('gst_state_code', function ($row) {
                        return $row->gst_state_code ? e($row->gst_state_code) : 'N/A';
                    })
                    ->addColumn('created_date', function ($row) {
                        return $row->created_at ? $row->created_at->format('d-M-Y') : 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return view('state.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('state.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action'])
                    ->make(true);
            }

            return view('state.index');
        } catch (\Exception $e) {
            Log::error("State Index Error: " . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load states.'], 500);
            }
            return back()->with('error', 'Could not load states.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('state.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:states,name',
            'country' => 'required|string|max:100',
            'state_code' => 'required|string|max:50',
            'gst_state_code' => 'required|string|max:50',
            'remark' => 'nullable|string|max:1000',
        ]);

        try {
            State::create([
                'name' => $request->name,
                'country' => $request->country,
                'state_code' => $request->state_code,
                'gst_state_code' => $request->gst_state_code,
                'remark' => $request->remark,
                'created_by' => auth()->id(),
            ]);

            return redirect()->route('states.index')->with('success', 'State created successfully.');
        } catch (\Exception $e) {
            Log::error("State Store Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Something went wrong.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $state = State::withTrashed()->findOrFail($id);
        return view('state.show', compact('state'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(State $state)
    {
        return view('state.edit', compact('state'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, State $state)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:states,name,' . $state->id,
            'country' => 'required|string|max:100',
            'state_code' => 'required|string|max:50',
            'gst_state_code' => 'required|string|max:50',
            'remark' => 'nullable|string|max:1000',
        ]);

        try {
            $state->update([
                'name' => $request->name,
                'country' => $request->country,
                'state_code' => $request->state_code,
                'gst_state_code' => $request->gst_state_code,
                'remark' => $request->remark,
            ]);

            return redirect()->route('states.index')->with('success', 'State updated successfully.');
        } catch (\Exception $e) {
            Log::error("State Update Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Update failed.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(State $state)
    {
        try {
            $state->delete();
            return redirect()->route('states.index')->with('success', 'State Inactivated successfully.');
        } catch (\Exception $e) {
            Log::error("State Delete Error: " . $e->getMessage());
            return back()->with('error', 'Deletion failed.');
        }
    }

    /**
     * Restore the soft deleted record.
     */
    public function restore($id)
    {
        try {
            $state = State::withTrashed()->findOrFail($id);
            $state->restore();
            return redirect()->back()->with('success', 'State activated successfully.');
        } catch (\Exception $e) {
            Log::error("State Restore Error: " . $e->getMessage());
            return back()->with('error', 'Restoration failed.');
        }
    }

    /**
     * Permanently delete the record.
     */
    public function forceDelete($id)
    {
        try {
            $state = State::withTrashed()->findOrFail($id);
            $state->forceDelete();
            return back()->with('success', 'State deleted permanently.');
        } catch (\Exception $e) {
            Log::error("State ForceDelete Error: " . $e->getMessage());
            return back()->with('error', 'Permanent deletion failed.');
        }
    }
}
