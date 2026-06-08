<?php

namespace App\Http\Controllers\Government;

use App\Http\Controllers\Controller;
use App\Models\Contractor;
use App\Models\District;
use App\Models\Employee;
use App\Models\GovtProject;
use App\Models\GovtProjectTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GovtProjectController extends Controller
{
    public function index()
    {
        $projects = GovtProject::with('template')
            ->withCount('sites')
            ->latest()
            ->get();

        return view('government.project.index', compact('projects'));
    }

    public function create()
    {
        return view('government.project.create', [
            'templates' => $this->activeTemplates(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProject($request);

        $project = GovtProject::create([
            'name'                     => $validated['name'],
            'description'              => $validated['description'] ?? null,
            'govt_project_template_id' => $validated['govt_project_template_id'],
            'status'                   => $validated['status'] ?? 'Confirmed',
            'estimated_start_date'     => $validated['estimated_start_date'] ?? null,
            'estimated_end_date'       => $validated['estimated_end_date'] ?? null,
            'actual_start_date'        => $validated['actual_start_date'] ?? null,
            'actual_end_date'          => $validated['actual_end_date'] ?? null,
            'notes'                    => $validated['notes'] ?? null,
            'created_by'               => Auth::id(),
        ]);

        return redirect()->route('government.projects.show', $project->id)
            ->with('success', 'Government Project created. Now add its sites.');
    }

    public function show($id)
    {
        $project = GovtProject::with(['template'])->findOrFail($id);

        // Sites grouped by State → District for the multi-level view.
        $sites = $project->sites()
            ->with(['district.state', 'assignedEmployee', 'assignedContractor'])
            ->orderBy('name')
            ->get();

        $grouped = $sites->groupBy(fn ($s) => optional(optional($s->district)->state)->name ?? 'Unknown State')
            ->map(fn ($stateSites) => $stateSites->groupBy(fn ($s) => optional($s->district)->name ?? 'Unknown District'));

        // Per-site task stats for the card view (one grouped query, no N+1):
        // total/done tasks and the "current" task (first In Progress, else first
        // not-Completed) in template phase → task order.
        $siteStats = $this->siteTaskStats($sites->pluck('id')->all());

        $statuses    = ['Pending', 'In Progress', 'Completed', 'On Hold', 'Cancelled'];
        $states      = \App\Models\State::orderBy('name')->get(['id', 'name']);
        $districts   = District::orderBy('name')->get(['id', 'name', 'state_id']);
        $employees   = Employee::where('status', 'Active')->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name']);
        $contractors = Contractor::orderBy('name')->get(['id', 'name']);

        return view('government.project.show', compact(
            'project', 'sites', 'grouped', 'statuses', 'states', 'districts', 'employees', 'contractors', 'siteStats'
        ));
    }

    /**
     * Per-site task stats keyed by site id:
     *   ['total' => int, 'done' => int, 'pct' => int, 'current' => ?string].
     */
    private function siteTaskStats(array $siteIds): array
    {
        if (empty($siteIds)) {
            return [];
        }

        $rows = \Illuminate\Support\Facades\DB::table('govt_site_tasks as t')
            ->join('govt_site_phases as p', 't.govt_site_phase_id', '=', 'p.id')
            ->leftJoin('govt_task_masters as tm', 't.govt_task_master_id', '=', 'tm.id')
            ->whereIn('p.govt_site_id', $siteIds)
            ->orderBy('p.sort_order')->orderBy('p.id')->orderBy('t.sort_order')->orderBy('t.id')
            ->get(['p.govt_site_id as sid', 'tm.name as task', 't.status']);

        $stats = [];
        foreach ($rows as $r) {
            $s = &$stats[$r->sid];
            $s['total'] = ($s['total'] ?? 0) + 1;
            if ($r->status === 'Completed') {
                $s['done'] = ($s['done'] ?? 0) + 1;
            }
            // First In Progress wins; otherwise remember the first not-Completed.
            if ($r->status === 'In Progress' && empty($s['inprog'])) {
                $s['current'] = $r->task;
                $s['inprog']  = true;
            } elseif (empty($s['inprog']) && empty($s['current']) && $r->status !== 'Completed') {
                $s['current'] = $r->task;
            }
            unset($s);
        }

        foreach ($stats as $sid => $s) {
            $total = $s['total'] ?? 0;
            $done  = $s['done'] ?? 0;
            $stats[$sid] = [
                'total'   => $total,
                'done'    => $done,
                'pct'     => $total ? (int) round($done / $total * 100) : 0,
                'current' => $s['current'] ?? ($total && $done === $total ? null : null),
            ];
        }
        return $stats;
    }

    public function edit($id)
    {
        $project = GovtProject::findOrFail($id);

        return view('government.project.edit', [
            'project'   => $project,
            'templates' => $this->activeTemplates(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $project = GovtProject::findOrFail($id);
        $validated = $this->validateProject($request, $project);

        $project->update([
            'name'                 => $validated['name'],
            'description'          => $validated['description'] ?? null,
            // Template is locked once sites exist (changing it would desync sites).
            'govt_project_template_id' => $project->sites()->exists()
                ? $project->govt_project_template_id
                : $validated['govt_project_template_id'],
            'status'               => $validated['status'] ?? $project->status,
            'estimated_start_date' => $validated['estimated_start_date'] ?? null,
            'estimated_end_date'   => $validated['estimated_end_date'] ?? null,
            'actual_start_date'    => $validated['actual_start_date'] ?? null,
            'actual_end_date'      => $validated['actual_end_date'] ?? null,
            'notes'                => $validated['notes'] ?? null,
        ]);

        return redirect()->route('government.projects.show', $project->id)
            ->with('success', 'Government Project updated.');
    }

    public function destroy($id)
    {
        $project = GovtProject::findOrFail($id);
        $project->delete(); // sites + their phases/tasks cascade

        return redirect()->route('government.projects.index')
            ->with('success', 'Government Project deleted.');
    }

    private function activeTemplates()
    {
        return GovtProjectTemplate::where('status', 'Active')->orderBy('name')->get(['id', 'name']);
    }

    private function validateProject(Request $request, ?GovtProject $project = null): array
    {
        $rules = [
            'name'                 => 'required|string|max:255',
            'description'          => 'nullable|string',
            'status'               => 'nullable|in:Confirmed,In Progress,Completed,On Hold,Cancelled',
            'estimated_start_date' => 'nullable|date',
            'estimated_end_date'   => 'nullable|date|after_or_equal:estimated_start_date',
            'actual_start_date'    => 'nullable|date',
            'actual_end_date'      => 'nullable|date|after_or_equal:actual_start_date',
            'notes'                => 'nullable|string',
        ];

        // Template only required/changeable while the project has no sites yet.
        if (!$project || !$project->sites()->exists()) {
            $rules['govt_project_template_id'] = 'required|integer|exists:govt_project_templates,id';
        }

        return $request->validate($rules);
    }
}
