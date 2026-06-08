<?php

namespace App\Http\Controllers;

use App\Models\ProjectNameMaster;
use App\Models\ProjectType;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

use Yajra\DataTables\Facades\DataTables;

class ProjectTypeController extends Controller
{
    /**
     * Display a listing of project types.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = ProjectType::with(['project' => function ($query) {
                    $query->withTrashed();
                }])->withTrashed()
                    ->withCount([
                        // Total Usage (including soft-deleted) - for Delete button rule
                        'taskMasters as total_task_masters_count' => function ($q) {
                            $q->withTrashed();
                        },
                        'schemeMasters as total_scheme_masters_count' => function ($q) {
                            $q->withTrashed();
                        },
                        'projects as total_projects_count' => function ($q) {
                            $q->withTrashed();
                        },

                        // Active Usage - for Inactive button rule
                        'taskMasters',
                        'schemeMasters',
                        'projects'
                    ])
                    ->latest();

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('name', function ($row) {
                        return '<strong>' . e($row->name) . '</strong>';
                    })
                    ->addColumn('remark', function ($row) {
                        if ($row->remark) {
                            return nl2br(e(wordwrap($row->remark, 50, "\n", true)));
                        }
                        return 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return view('project_type.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        $totalUsage = $row->total_task_masters_count + $row->total_scheme_masters_count + $row->total_projects_count;
                        $activeUsage = $row->task_masters_count + $row->scheme_masters_count + $row->projects_count;

                        return view('project_type.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at,
                            'totalUsage' => $totalUsage,
                            'activeUsage' => $activeUsage
                        ])->render();
                    })
                    ->rawColumns(['name', 'remark', 'status', 'action'])
                    ->make(true);
            }

            return view('project_type.index');
        } catch (Exception $e) {
            Log::error('ProjectType Index Error: ' . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load project types.'], 500);
            }
            return view('project_type.index')->with('error', 'Could not load project types: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new project type.
     */
    public function create(): View
    {
        $projects = ProjectNameMaster::withTrashed()->get();

        return view('project_type.create', compact('projects'));
    }

    /**
     * Store a newly created project type.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'nullable|exists:project_name_masters,id',
            'name' => 'required|string|max:255|unique:project_types,name',
            'remark' => 'nullable|string|max:500',
        ]);

        try {
            ProjectType::create($validated);

            return redirect()->route('project-type.index')
                ->with('success', 'Project Type created successfully.');
        } catch (Exception $e) {
            Log::error('ProjectType Store Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Something went wrong!');
        }
    }

    /**
     * Show the form for editing.
     */
    public function edit(int $id): View
    {
        $projectType = ProjectType::findOrFail($id);
        $projects = ProjectNameMaster::withTrashed()->get();

        return view('project_type.edit', compact('projectType', 'projects'));
    }

    /**
     * Update the project type.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $projectType = ProjectType::findOrFail($id);

        $validated = $request->validate([
            'project_id' => 'nullable|exists:project_name_masters,id',
            'name' => "required|string|max:255|unique:project_types,name,{$id}",
            'remark' => 'nullable|string|max:500',
        ]);

        try {
            $projectType->update($validated);

            return redirect()->route('project-type.index')
                ->with('success', 'Project Type updated successfully.');
        } catch (Exception $e) {
            Log::error('ProjectType Update Error: '.$e->getMessage());

            return back()->withInput()->with('error', 'Update failed.');
        }
    }

    /**
     * Soft Delete
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $projectType = ProjectType::findOrFail($id);

            // Block inactivation if used anywhere in active records dynamically
            if ($projectType->isUsedInAnyTransaction()) {
                return back()->with('msg', 'Cannot Inactivate: This Project Type is currently in use in transaction records.');
            }

            $projectType->delete();

            return back()->with('success', 'Project Type deactivated successfully.');
        } catch (Exception $e) {
            Log::error('ProjectType Delete Error: '.$e->getMessage());

            return back()->with('error', 'Deletion failed.');
        }
    }

    /**
     * Restore
     */
    public function restore(int $id): RedirectResponse
    {
        try {
            $projectType = ProjectType::withTrashed()->findOrFail($id);
            $projectType->restore();

            return back()->with('success', 'Project Type activated successfully.');
        } catch (Exception $e) {
            Log::error('ProjectType Restore Error: '.$e->getMessage());

            return back()->with('error', 'Restoration failed.');
        }
    }

    /**
     * Permanent Delete (Force Delete)
     */
    public function forceDelete(int $id): RedirectResponse
    {
        try {
            $projectType = ProjectType::withTrashed()->findOrFail($id);

            // Block permanent deletion if used anywhere historically dynamically
            if ($projectType->isUsedInAnyTransaction()) {
                return back()->with('error', 'Cannot delete permanently. This Project Type is currently in use in transaction records.');
            }

            $projectType->forceDelete();

            return back()->with('success', 'Project Type deleted permanently.');
        } catch (Exception $e) {
            Log::error('ProjectType ForceDelete Error: '.$e->getMessage());

            return back()->with('error', 'Permanent deletion failed. It might be linked to other records.');
        }
    }
}
