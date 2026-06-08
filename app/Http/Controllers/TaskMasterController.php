<?php

namespace App\Http\Controllers;

use App\Models\Phase;
use App\Models\ProjectNameMaster;
use App\Models\ProjectType;
use App\Models\TaskMaster;
use App\Models\TaskMasterDetail;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

use Yajra\DataTables\Facades\DataTables;

class TaskMasterController extends Controller
{
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = TaskMaster::with([
                    'phase', 
                    'details', 
                    'projectName',
                    'projectType' => function($q) { $q->withTrashed(); },
                ])->withTrashed()->latest();

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('project_type', function ($row) {
                        return $row->projectType ? $row->projectType->name : 'N/A';
                    })
                    ->addColumn('project_name', function ($row) {
                        return $row->projectName ? $row->projectName->name : 'N/A';
                    })
                    ->addColumn('phase_name', function ($row) {
                        return $row->phase ? $row->phase->name : 'N/A';
                    })
                    ->addColumn('total_tasks', function ($row) {
                        return '<button type="button" class="badge border-primary border text-primary view-tasks-btn" style="text-align: left;" data-tasks="' . e(json_encode($row->details)) . '" data-project="' . e($row->projectType->project->name ?? 'N/A') . '" data-phase="' . e($row->phase->name ?? 'N/A') . '">' . $row->details->count() . '</button>';
                    })
                    ->addColumn('created_date', function ($row) {
                        return $row->created_at ? $row->created_at->format('d M, Y | h:i A') : 'N/A';
                    })
                    ->addColumn('status', function ($row) {
                        return view('task_master.status', [
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->addColumn('action', function ($row) {
                        return view('task_master.actions', [
                            'id' => $row->id,
                            'deleted_at' => $row->deleted_at
                        ])->render();
                    })
                    ->rawColumns(['total_tasks', 'status', 'action'])
                    ->make(true);
            }

            return view('task_master.index');
        } catch (Exception $e) {
            Log::error('TaskMaster Index Error: '.$e->getMessage());
            if ($request->ajax()) {
                return response()->json(['error' => 'Unable to load task master data.'], 500);
            }
            return view('task_master.index', ['taskMasters' => []])->with('error', 'Could not load tasks.');
        }
    }

    public function create(): View
    {
        $phases = Phase::all();
        $projectTypes = ProjectType::with('project')->get();
        $projectNames = ProjectNameMaster::all();

        return view('task_master.create', compact('phases', 'projectTypes', 'projectNames'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'project_type_id' => 'required|exists:project_types,id',
            'phase_id' => [
                'required',
                'exists:phases,id',
                \Illuminate\Validation\Rule::unique('task_masters')->where(function ($query) use ($request) {
                    return $query->where('project_type_id', $request->project_type_id)
                        ->where('project_name_id', $request->project_name_id ?: null)
                        ->where('phase_id', $request->phase_id)
                        ->whereNull('deleted_at');
                })
            ],
            'remark' => 'nullable|string',
            'contact_name' => 'required|array|min:1',
            'contact_name.*' => 'required|string|max:255',
            'contact_description' => 'nullable|array',
        ], [
            'phase_id.unique' => 'This Phase is already assigned to the selected Project Type and Project Name. Please select a different Phase.',
            'contact_name.required' => 'At least one Task Name is required.',
            'contact_name.min' => 'At least one Task Name is required.',
            'contact_name.*.required' => 'The Task Name field is required for all rows.',
        ]);

        try {
            DB::beginTransaction();

            $master = TaskMaster::create([
                'project_type_id' => $request->project_type_id,
                'project_name_id' => $request->project_name_id ?: null,
                'phase_id' => $request->phase_id,
                'remark' => $request->remark,
            ]);

            if ($request->has('contact_name')) {
                foreach ($request->contact_name as $index => $name) {
                    TaskMasterDetail::create([
                        'task_master_id' => $master->id,
                        'task_name' => $name,
                        'description' => $request->contact_description[$index] ?? null,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('task-master.index')->with('success', 'Task Master created successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('TaskMaster Store Error: '.$e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Something went wrong.');
        }
    }

    public function edit(int $id): View
    {
        $taskMaster = TaskMaster::with('details')->findOrFail($id);
        $phases = Phase::all();
        $projectTypes = ProjectType::with('project')->get();
        $projectNames = ProjectNameMaster::all();

        return view('task_master.edit', compact('taskMaster', 'phases', 'projectTypes', 'projectNames'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'project_type_id' => 'required|exists:project_types,id',
            'phase_id' => [
                'required',
                'exists:phases,id',
                \Illuminate\Validation\Rule::unique('task_masters')->ignore($id)->where(function ($query) use ($request) {
                    return $query->where('project_type_id', $request->project_type_id)
                        ->where('project_name_id', $request->project_name_id ?: null)
                        ->where('phase_id', $request->phase_id)
                        ->whereNull('deleted_at');
                })
            ],
            'remark' => 'nullable|string',
            'contact_name' => 'required|array|min:1',
            'contact_name.*' => 'required|string|max:255',
            'contact_description' => 'nullable|array',
        ], [
            'phase_id.unique' => 'The Task With this combination is already exists. Please select a different Phase.',
            'contact_name.required' => 'At least one Task Name is required.',
            'contact_name.min' => 'At least one Task Name is required.',
            'contact_name.*.required' => 'The Task Name field is required for all rows.',
        ]);

        try {
            DB::beginTransaction();

            $master = TaskMaster::findOrFail($id);
            $master->update([
                'project_type_id' => $request->project_type_id,
                'project_name_id' => $request->project_name_id ?: null,
                'phase_id' => $request->phase_id,
                'remark' => $request->remark,
            ]);

            // Delete old details and recreate
            $master->details()->delete();

            if ($request->has('contact_name')) {
                foreach ($request->contact_name as $index => $name) {
                    TaskMasterDetail::create([
                        'task_master_id' => $master->id,
                        'task_name' => $name,
                        'description' => $request->contact_description[$index] ?? null,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('task-master.index')->with('success', 'Task Master updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('TaskMaster Update Error: '.$e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Something went wrong.');
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $taskMaster = TaskMaster::findOrFail($id);

            // Block inactivation if used anywhere dynamically
            if ($taskMaster->isUsedInAnyTransaction()) {
                return redirect()->back()->with('error', 'Cannot Inactivate: This Task Master is currently in use in transaction records.');
            }

            $taskMaster->delete();

            return redirect()->route('task-master.index')->with('success', 'Task Master deactivated successfully.');
        } catch (Exception $e) {
            Log::error('TaskMaster Delete Error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong.');
        }
    }

    public function show(int $id): View
    {
        $taskMaster = TaskMaster::with(['phase', 'details', 'projectType.project'])->findOrFail($id);

        return view('task_master.show', compact('taskMaster'));
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            TaskMaster::withTrashed()->findOrFail($id)->restore();

            return redirect()->route('task-master.index')->with('success', 'Task Master activated successfully.');
        } catch (Exception $e) {
            Log::error('TaskMaster Restore Error: '.$e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong.');
        }
    }

    /**
     * Permanent Delete (Force Delete)
     */
    public function forceDelete(int $id): RedirectResponse
    {
        try {
            $master = TaskMaster::withTrashed()->findOrFail($id);

            // Check total historical usage dynamically
            if ($master->isUsedInAnyTransaction()) {
                return redirect()->back()->with('error', 'Cannot delete permanently. This Task Master is currently in use in transaction records.');
            }

            DB::beginTransaction();
            
            // Delete associated details first (TaskMasterDetail doesn't have SoftDeletes so we delete them properly)
            $master->details()->delete();
            
            // Now force delete the master
            $master->forceDelete();

            DB::commit();
            return redirect()->route('task-master.index')->with('success', 'Task Master deleted permanently.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('TaskMaster ForceDelete Error: '.$e->getMessage());
            return redirect()->back()->with('error', 'Permanent deletion failed.');
        }
    }
}
