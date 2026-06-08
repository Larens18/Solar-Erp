<?php

namespace App\Http\Controllers;

use App\Models\ProjectNameMaster;
use App\Models\SchemeMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Exception;

use Yajra\DataTables\Facades\DataTables;

class ProjectNameMasterController extends Controller
{
    /**
     * Display a listing of project names.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = ProjectNameMaster::withTrashed()
                    ->withCount([
                        // Total Usage (including soft-deleted) - for Delete button rule
                        'projectTypes as total_project_types_count' => fn($q) => $q->withTrashed(),
                        'taskMasters as total_task_masters_count' => fn($q) => $q->withTrashed(),
                        
                        // Active Usage - for Inactive button rule
                        'projectTypes',
                        'taskMasters'
                    ])
                    ->latest();

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('name', function ($row) {
                        return '<strong>' . e($row->name) . '</strong>';
                    })
                    ->addColumn('project_name_code', function ($row) {
                        return $row->project_name_code ? $row->project_name_code : 'N/A';
                    })
                    ->addColumn('scheme_name', function ($row) {
                        return $row->scheme_name ? $row->scheme_name : 'N/A';
                    })
                    ->addColumn('project_type', function ($row) {
                        return $row->project_type ? $row->project_type : 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return view('project_name_master.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        $totalUsage = $row->total_project_types_count + $row->total_task_masters_count;
                        $activeUsage = $row->project_types_count + $row->task_masters_count;

                        return view('project_name_master.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at,
                            'totalUsage' => $totalUsage,
                            'activeUsage' => $activeUsage
                        ])->render();
                    })
                    ->rawColumns(['name', 'status', 'action'])
                    ->make(true);
            }

            return view('project_name_master.index');
        } catch (Exception $e) {
            Log::error("ProjectNameMaster Index Error: " . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load project names.'], 500);
            }
            return view('project_name_master.index')->with('error', 'Could not load project names.');
        }
    }

    /**
     * Show the form for creating a new project name.
     */
    public function create(): View
    {
        $schemes = SchemeMaster::where('status', 1)->get();
        return view('project_name_master.create', compact('schemes'));
    }

    /**
     * Store a newly created project name.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:255|unique:project_name_masters,name',
            'project_name_code' => 'required|string|max:255|unique:project_name_masters,project_name_code',
            'scheme_id'         => 'required|exists:scheme_masters,id',
            'remark'            => 'nullable|string',
        ]);

        try {
            $scheme = SchemeMaster::find($request->scheme_id);
            
            $data = $validated;
            $data['scheme_name']     = $scheme ? $scheme->scheme_name : null;
            $data['project_type_id'] = $scheme ? $scheme->project_type_id : null;
            $data['project_type']    = $scheme ? $scheme->project_type : null;
            $data['created_by']      = auth()->id() ?? 1;

            ProjectNameMaster::create($data);

            return redirect()->route('project-name-master.index')
                ->with('success', 'Project Name created successfully.');
        } catch (Exception $e) {
            Log::error("ProjectNameMaster Store Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Something went wrong!');
        }
    }

    /**
     * Show the form for editing.
     */
    public function edit(int $id): View
    {
        $project = ProjectNameMaster::findOrFail($id);
        $schemes = SchemeMaster::where('status', 1)->get();
        return view('project_name_master.edit', compact('project', 'schemes'));
    }

    /**
     * Update the project name.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $project = ProjectNameMaster::findOrFail($id);

        $validated = $request->validate([
            'name'              => "required|string|max:255|unique:project_name_masters,name,{$id}",
            'project_name_code' => "required|string|max:255|unique:project_name_masters,project_name_code,{$id}",
            'scheme_id'         => 'required|exists:scheme_masters,id',
            'remark'            => 'nullable|string',
        ]);

        try {
            $scheme = SchemeMaster::find($request->scheme_id);

            $data = $validated;
            $data['scheme_name']     = $scheme ? $scheme->scheme_name : null;
            $data['project_type_id'] = $scheme ? $scheme->project_type_id : null;
            $data['project_type']    = $scheme ? $scheme->project_type : null;

            $project->update($data);

            return redirect()->route('project-name-master.index')
                ->with('success', 'Project Name updated successfully.');
        } catch (Exception $e) {
            Log::error("ProjectNameMaster Update Error: " . $e->getMessage());
            return back()->withInput()->with('error', 'Update failed.');
        }
    }

    /**
     * Soft Delete (Inactive)
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $project = ProjectNameMaster::findOrFail($id);

            // Block inactivation if used anywhere dynamically
            if ($project->isUsedInAnyTransaction()) {
                return back()->with('msg', 'Cannot Inactivate: This Project is currently in use in transaction records.');
            }

            $project->delete();

            return back()->with('success', 'Project Name Inactivated successfully.');
        } catch (Exception $e) {
            Log::error("ProjectNameMaster Delete Error: " . $e->getMessage());
            return back()->with('error', 'Deletion failed.');
        }
    }

    /**
     * Restore (Activate)
     */
    public function restore(int $id): RedirectResponse
    {
        try {
            $project = ProjectNameMaster::withTrashed()->findOrFail($id);
            $project->restore();

            return back()->with('success', 'Project Name activated successfully.');
        } catch (Exception $e) {
            Log::error("ProjectNameMaster Restore Error: " . $e->getMessage());
            return back()->with('error', 'Restoration failed.');
        }
    }

    /**
     * Permanent Delete (Force Delete)
     */
    public function forceDelete(int $id): RedirectResponse
    {
        try {
            $project = ProjectNameMaster::withTrashed()->findOrFail($id);

            // Block permanent deletion if used anywhere historically dynamically
            if ($project->isUsedInAnyTransaction()) {
                return back()->with('error', 'Cannot delete permanently. This Project is currently in use in transaction records.');
            }

            $project->forceDelete();

            return back()->with('success', 'Project Name deleted permanently.');
        } catch (Exception $e) {
            Log::error("ProjectNameMaster ForceDelete Error: " . $e->getMessage());
            return back()->with('error', 'Permanent deletion failed. It might be linked to other records.');
        }
    }
    /**
     * Display the specified project name.
     */
    public function show(int $id): View
    {
        try {
            $project = ProjectNameMaster::withTrashed()->with(['creator', 'scheme'])->findOrFail($id);
            return view('project_name_master.show', compact('project'));
        } catch (Exception $e) {
            Log::error("ProjectNameMaster Show Error: " . $e->getMessage());
            return redirect()->route('project-name-master.index')->with('error', 'Project Name not found.');
        }
    }
}
