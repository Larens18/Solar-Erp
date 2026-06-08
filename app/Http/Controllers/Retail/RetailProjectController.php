<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\RetailPhaseMaster;
use App\Models\RetailProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RetailProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-Project-Templates-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-Project-Templates-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-Project-Templates-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-Project-Templates-View', ['only' => ['show']]);
        $this->middleware('permission:Retail-Project-Templates-Active', ['only' => ['status']]);
    }

    public function index()
    {
        $projects = RetailProject::with(['phases.phaseMaster', 'phases.tasks.taskMaster', 'creator'])
            ->withCount('phases')
            ->orderByRaw("status = 'Inactive'")   // Active first, Inactive last
            ->orderBy('created_at', 'desc')       // latest first
            ->get();

        return view('retail.project.index', compact('projects'));
    }

    public function create()
    {
        return view('retail.project.create', [
            'phaseMasters' => $this->loadActivePhaseMasters(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProject($request);

        DB::transaction(function () use ($validated, $request) {
            $project = RetailProject::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'status' => 'Active',
                'created_by' => Auth::id(),
            ]);

            $this->syncPhasesAndTasks($project, $request->input('phases', []));
        });

        return redirect()->route('retail.project-master.index')
            ->with('success', 'Project Template Created Successfully');
    }

    public function show($id)
    {
        $project = RetailProject::with([
            'phases.phaseMaster',
            'phases.tasks.taskMaster.form',
            'creator',
        ])->findOrFail($id);

        $allProjects = RetailProject::orderBy('name')->get(['id', 'name']);

        return view('retail.project.show', compact('project', 'allProjects'));
    }

    public function edit($id)
    {
        $project = RetailProject::with(['phases.phaseMaster', 'phases.tasks.taskMaster'])
            ->findOrFail($id);

        return view('retail.project.edit', [
            'project' => $project,
            'phaseMasters' => $this->loadActivePhaseMasters(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $project = RetailProject::findOrFail($id);
        $validated = $this->validateProject($request, $id);

        DB::transaction(function () use ($project, $validated, $request) {
            $project->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            $project->phases()->delete();
            $this->syncPhasesAndTasks($project, $request->input('phases', []));
        });

        return redirect()->route('retail.project-master.index')
            ->with('success', 'Project Template Updated Successfully');
    }

    public function destroy($id)
    {
        $project = RetailProject::findOrFail($id);
        $project->delete();

        return redirect()->route('retail.project-master.index')
            ->with('success', 'Project Template Deleted Successfully');
    }

    public function status($id)
    {
        $project = RetailProject::findOrFail($id);
        $project->status = $project->status === 'Active' ? 'Inactive' : 'Active';
        $project->save();

        return redirect()->back()->with('success', 'Status Updated Successfully');
    }

    private function loadActivePhaseMasters()
    {
        return RetailPhaseMaster::with(['activeTasks' => fn($q) => $q->orderBy('sort_order')->orderBy('name')])
            ->where('status', 'Active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function validateProject(Request $request, $id = null): array
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('retail_projects', 'name')->ignore($id),
            ],
            'description' => 'nullable|string',
            'phases' => 'required|array|min:1',
            'phases.*.retail_phase_master_id' => [
                'required', 'integer', 'distinct',
                Rule::exists('retail_phase_masters', 'id'),
            ],
            'phases.*.tasks' => 'nullable|array',
            'phases.*.tasks.*.retail_task_master_id' => [
                'required', 'integer',
                Rule::exists('retail_task_masters', 'id'),
            ],
            'phases.*.tasks.*.task_kind' => 'nullable|in:normal,bom,dispatch',
        ], [
            'phases.required' => 'Add at least one phase.',
            'phases.*.retail_phase_master_id.required' => 'Select a phase.',
            'phases.*.retail_phase_master_id.distinct' => 'The same phase has been added more than once.',
            'phases.*.tasks.*.retail_task_master_id.required' => 'Select a task.',
        ]);

        // Every project needs exactly one BOM task and exactly one Dispatch
        // task. They are mandatory, fixed-form tasks; the rest are normal
        // custom-form tasks.
        $bomCount = 0;
        $dispatchCount = 0;
        foreach ($validated['phases'] ?? [] as $phase) {
            foreach ($phase['tasks'] ?? [] as $task) {
                if (empty($task['retail_task_master_id'])) {
                    continue;
                }
                $kind = $task['task_kind'] ?? 'normal';
                if ($kind === 'bom') {
                    $bomCount++;
                } elseif ($kind === 'dispatch') {
                    $dispatchCount++;
                }
            }
        }

        $problems = [];
        if ($bomCount !== 1) {
            $problems[] = $bomCount === 0
                ? 'Mark exactly one task as the BOM Task.'
                : "Only one BOM Task is allowed (you marked {$bomCount}).";
        }
        if ($dispatchCount !== 1) {
            $problems[] = $dispatchCount === 0
                ? 'Mark exactly one task as the Dispatch Task.'
                : "Only one Dispatch Task is allowed (you marked {$dispatchCount}).";
        }
        if (!empty($problems)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'phases' => implode(' ', $problems),
            ]);
        }

        return $validated;
    }

    private function syncPhasesAndTasks(RetailProject $project, array $phases): void
    {
        foreach (array_values($phases) as $phaseIndex => $phaseData) {
            $phase = $project->phases()->create([
                'retail_phase_master_id' => $phaseData['retail_phase_master_id'],
                'sort_order' => $phaseIndex,
            ]);

            $tasks = $phaseData['tasks'] ?? [];
            $seenTaskIds = [];

            foreach (array_values($tasks) as $taskIndex => $taskData) {
                $taskMasterId = $taskData['retail_task_master_id'] ?? null;
                if (!$taskMasterId || in_array($taskMasterId, $seenTaskIds, true)) {
                    continue;
                }

                $kind = $taskData['task_kind'] ?? 'normal';
                $phase->tasks()->create([
                    'retail_task_master_id' => $taskMasterId,
                    'is_bom'      => $kind === 'bom',
                    'is_dispatch' => $kind === 'dispatch',
                    'sort_order'  => $taskIndex,
                ]);

                $seenTaskIds[] = $taskMasterId;
            }
        }
    }
}
