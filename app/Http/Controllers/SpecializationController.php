<?php

namespace App\Http\Controllers;

use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class SpecializationController extends Controller
{


        public function __construct()
    {
        $this->middleware('permission:Specialization-Index', ['only' => ['index']]);
        $this->middleware('permission:Specialization-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Specialization-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Specialization-View', ['only' => ['show']]);
        $this->middleware('permission:Specialization-Active', ['only' => ['restore']]);
        $this->middleware('permission:Specialization-Inactive', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = Specialization::withTrashed()
               ->orderByRaw('deleted_at IS NOT NULL') // non-deleted first, deleted last
                ->orderBy('created_at', 'desc');       // latest first

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->editColumn('name', function ($row) {
                        return '<strong>' . e($row->name) . '</strong>';
                    })
                    ->editColumn('remark', function ($row) {
                        return $row->remark ? e($row->remark) : 'N/A';
                    })
                    ->addColumn('created_date', function ($row) {
                        return $row->created_at ? $row->created_at->format('d-M-Y') : 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return view('specialization.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('specialization.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action'])
                    ->make(true);
            }

            return view('specialization.index');
        } catch (\Exception $e) {
            Log::error("Specialization Index Error: " . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load specializations.'], 500);
            }
            return back()->with('error', 'Could not load specializations.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('specialization.create');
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
                Rule::unique('specializations')
            ],
            'remark' => 'nullable|string|max:1000',
        ], [
            'name.unique' => 'This specialization already exists.'
        ]);

        try {
            Specialization::create([
                'name' => $request->name,
                'remark' => $request->remark,
                'created_by' => auth()->id(),
            ]);

            return redirect()->route('specializations.index')->with('success', 'Specialization created successfully.');
        } catch (\Exception $e) {
            Log::error("Specialization Store Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Something went wrong.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $specialization = Specialization::with('creator')->withTrashed()->findOrFail($id);
        return view('specialization.show', compact('specialization'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $specialization = Specialization::findOrFail($id);
        return view('specialization.edit', compact('specialization'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $specialization = Specialization::findOrFail($id);

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('specializations')->ignore($specialization->id)
            ],
            'remark' => 'nullable|string|max:1000',
        ], [
            'name.unique' => 'This specialization already exists.'
        ]);

        try {
            $specialization->update([
                'name' => $request->name,
                'remark' => $request->remark,
            ]);

            return redirect()->route('specializations.index')->with('success', 'Specialization updated successfully.');
        } catch (\Exception $e) {
            Log::error("Specialization Update Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Update failed.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $specialization = Specialization::findOrFail($id);
            $specialization->delete();
            return redirect()->route('specializations.index')->with('success', 'Specialization Inactivated successfully.');
        } catch (\Exception $e) {
            Log::error("Specialization Delete Error: " . $e->getMessage());
            return back()->with('error', 'Deletion failed.');
        }
    }

    /**
     * Restore the soft deleted record.
     */
    public function restore($id)
    {
        try {
            $specialization = Specialization::withTrashed()->findOrFail($id);
            $specialization->restore();
            return redirect()->back()->with('success', 'Specialization activated successfully.');
        } catch (\Exception $e) {
            Log::error("Specialization Restore Error: " . $e->getMessage());
            return back()->with('error', 'Restoration failed.');
        }
    }

    /**
     * Permanently delete the record.
     */
    public function forceDelete($id)
    {
        try {
            $specialization = Specialization::withTrashed()->findOrFail($id);
            $specialization->forceDelete();
            return back()->with('success', 'Specialization deleted permanently.');
        } catch (\Exception $e) {
            Log::error("Specialization ForceDelete Error: " . $e->getMessage());
            return back()->with('error', 'Permanent deletion failed.');
        }
    }
}
