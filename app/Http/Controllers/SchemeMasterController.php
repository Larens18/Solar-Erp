<?php

namespace App\Http\Controllers;

use App\Models\SchemeMaster;
use App\Models\ProjectType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

use Yajra\DataTables\Facades\DataTables;

class SchemeMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = SchemeMaster::withTrashed()
                    ->with(['projectType', 'creator'])
                    ->withCount([
                        'projects as total_projects_count' => fn($q) => $q->withTrashed(),
                        'projects'
                    ])
                    ->latest();

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('scheme_name', function ($row) {
                        return '<strong>' . e($row->scheme_name) . '</strong>';
                    })
                    ->addColumn('project_type', function ($row) {
                        return $row->projectType ? $row->projectType->name : 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return view('scheme_master.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('scheme_master.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at,
                            'totalProjects' => $row->total_projects_count,
                            'activeProjects' => $row->projects_count
                        ])->render();
                    })
                    ->rawColumns(['scheme_name', 'status', 'action'])
                    ->make(true);
            }

            return view('scheme_master.index');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load scheme master data.'], 500);
            }
            return view('scheme_master.index')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projectTypes = ProjectType::all();
        return view('scheme_master.create', compact('projectTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'scheme_name' => [
                'required', 'string', 'max:255',
                Rule::unique('scheme_masters')->where(function ($query) use ($request) {
                    return $query->where('scheme_code', $request->scheme_code)
                                 ->where('project_type_id', $request->project_type_id);
                })
            ],
            'scheme_code' => 'required|string|max:255',
            'project_type_id' => 'required|exists:project_types,id',
            'remark' => 'nullable|string',
        ]);

        $projectType = ProjectType::find($request->project_type_id);

        SchemeMaster::create([
            'scheme_name' => $request->scheme_name,
            'scheme_code' => $request->scheme_code,
            'project_type_id' => $request->project_type_id,
            'project_type' => $projectType ? $projectType->name : null,
            'remark' => $request->remark,
            'created_by' => Auth::id() ?? 1,
        ]);

        return redirect()->route('scheme-master.index')->with('success', 'Scheme Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $scheme = SchemeMaster::with(['projectType', 'creator'])->findOrFail($id);
        return view('scheme_master.show', compact('scheme'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $scheme = SchemeMaster::findOrFail($id);
        $projectTypes = ProjectType::all();
        return view('scheme_master.edite', compact('scheme', 'projectTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $scheme = SchemeMaster::findOrFail($id);
        $request->validate([
            'scheme_name' => [
                'required', 'string', 'max:255',
                Rule::unique('scheme_masters')->where(function ($query) use ($request) {
                    return $query->where('scheme_code', $request->scheme_code)
                                 ->where('project_type_id', $request->project_type_id);
                })->ignore($id)
            ],
            'scheme_code' => 'required|string|max:255',
            'project_type_id' => 'required|exists:project_types,id',
            'remark' => 'nullable|string',
        ]);

        $projectType = ProjectType::find($request->project_type_id);

        $scheme->update([
            'scheme_name' => $request->scheme_name,
            'scheme_code' => $request->scheme_code,
            'project_type_id' => $request->project_type_id,
            'project_type' => $projectType ? $projectType->name : null,
            'remark' => $request->remark,
        ]);

        return redirect()->route('scheme-master.index')->with('success', 'Scheme Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $scheme = SchemeMaster::findOrFail($id);
        $scheme->delete();
        return redirect()->route('scheme-master.index')->with('success', 'Scheme Deleted Successfully');
    }

    public function status($id)
    {
        $scheme = SchemeMaster::findOrFail($id);

        // Block inactivation if used anywhere dynamically
        if ($scheme->isUsedInAnyTransaction()) {
            return redirect()->back()->with('error', 'Cannot Inactivate: This Scheme is currently in use in transaction records.');
        }

        $scheme->status = !$scheme->status;
        $scheme->save();
        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    public function restore($id)
    {
        try {
            $scheme = SchemeMaster::withTrashed()->findOrFail($id);
            $scheme->restore();
            return back()->with('success', 'Scheme Activated Successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function forceDelete($id)
    {
        try {
            $scheme = SchemeMaster::withTrashed()->findOrFail($id);

            // Check total historical usage dynamically
            if ($scheme->isUsedInAnyTransaction()) {
                return back()->with('error', 'Cannot delete permanently. This Scheme is currently in use in transaction records.');
            }

            $scheme->forceDelete();
            return back()->with('success', 'Scheme Deleted Permanently');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
