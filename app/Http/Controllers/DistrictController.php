<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class DistrictController extends Controller
{


        public function __construct()
    {
        $this->middleware('permission:District-Index', ['only' => ['index']]);
        $this->middleware('permission:District-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:District-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:District-View', ['only' => ['show']]);
        $this->middleware('permission:District-Active', ['only' => ['restore']]);
        $this->middleware('permission:District-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = District::with(['state' => function ($q) { $q->withTrashed(); }])->withTrashed()
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');       // latest first

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('name', function ($row) {
                        return '<strong>' . e($row->name) . '</strong>';
                    })
                    ->addColumn('state', function ($row) {
                        return $row->state ? e($row->state->name) : 'N/A';
                    })
                    ->filterColumn('state', function ($query, $keyword) {
                        $query->whereHas('state', function ($q) use ($keyword) {
                            $q->where('name', 'like', "%{$keyword}%");
                        });
                    })
                    ->editColumn('remark', function ($row) {
                        return $row->remark ? e($row->remark) : 'N/A';
                    })
                    ->addColumn('created_date', function ($row) {
                        return $row->created_at ? $row->created_at->format('d-M-Y') : 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return view('district.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('district.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action'])
                    ->make(true);
            }

            return view('district.index');
        } catch (\Exception $e) {
            Log::error("District Index Error: " . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load districts.'], 500);
            }
            return back()->with('error', 'Could not load districts.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $states = State::orderBy('name')->get();
        return view('district.create', compact('states'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('districts')->where(function ($query) use ($request) {
                    return $query->where('state_id', $request->state_id);
                })
            ],
            'state_id' => 'required|exists:states,id',
            'remark' => 'nullable|string|max:1000',
        ], [
            'name.unique' => 'This district already exists in the selected state.'
        ]);

        try {
            District::create([
                'name' => $request->name,
                'state_id' => $request->state_id,
                'remark' => $request->remark,
                'created_by' => auth()->id(),
            ]);

            return redirect()->route('districts.index')->with('success', 'District created successfully.');
        } catch (\Exception $e) {
            Log::error("District Store Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Something went wrong.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $district = District::with(['state' => function ($q) { $q->withTrashed(); }, 'creator'])->withTrashed()->findOrFail($id);
        return view('district.show', compact('district'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $district = District::findOrFail($id);
        $states = State::withTrashed()
            ->where(function ($query) use ($district) {
                $query->whereNull('deleted_at')
                      ->orWhere('id', $district->state_id);
            })
            ->orderBy('name')
            ->get();
        return view('district.edit', compact('district', 'states'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $district = District::findOrFail($id);

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('districts')->ignore($district->id)->where(function ($query) use ($request) {
                    return $query->where('state_id', $request->state_id);
                })
            ],
            'state_id' => 'required|exists:states,id',
            'remark' => 'nullable|string|max:1000',
        ], [
            'name.unique' => 'This district already exists in the selected state.'
        ]);

        try {
            $district->update([
                'name' => $request->name,
                'state_id' => $request->state_id,
                'remark' => $request->remark,
            ]);

            return redirect()->route('districts.index')->with('success', 'District updated successfully.');
        } catch (\Exception $e) {
            Log::error("District Update Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Update failed.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $district = District::findOrFail($id);
            $district->delete();
            return redirect()->route('districts.index')->with('success', 'District Inactivated successfully.');
        } catch (\Exception $e) {
            Log::error("District Delete Error: " . $e->getMessage());
            return back()->with('error', 'Deletion failed.');
        }
    }

    /**
     * Restore the soft deleted record.
     */
    public function restore($id)
    {
        try {
            $district = District::withTrashed()->findOrFail($id);
            $district->restore();
            return redirect()->back()->with('success', 'District activated successfully.');
        } catch (\Exception $e) {
            Log::error("District Restore Error: " . $e->getMessage());
            return back()->with('error', 'Restoration failed.');
        }
    }

    /**
     * Permanently delete the record.
     */
    public function forceDelete($id)
    {
        try {
            $district = District::withTrashed()->findOrFail($id);
            $district->forceDelete();
            return back()->with('success', 'District deleted permanently.');
        } catch (\Exception $e) {
            Log::error("District ForceDelete Error: " . $e->getMessage());
            return back()->with('error', 'Permanent deletion failed.');
        }
    }
}
