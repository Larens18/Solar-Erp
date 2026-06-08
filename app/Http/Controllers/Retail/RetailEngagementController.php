<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\RetailContact;
use App\Models\RetailEngagement;
use App\Models\RetailEngagementPhase;
use App\Models\RetailEngagementTask;
use App\Models\RetailEngagementTaskHistory;
use App\Models\RetailProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RetailEngagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-Project-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-Project-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Retail-Project-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Retail-Project-View', ['only' => ['show']]);
        $this->middleware('permission:Retail-Project-Delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $engagements = RetailEngagement::with(['contact', 'template', 'phases'])
            ->latest()
            ->get();

        // Attach form-submission stats so the "Card" tab can render the
        // project overview cards.
        $ids = $engagements->pluck('id');
        $stats = collect();
        $formTaskCounts = collect();
        if ($ids->isNotEmpty()) {
            $stats = DB::table('retail_engagement_task_form_submissions as s')
                ->join('retail_engagement_tasks as t', 's.retail_engagement_task_id', '=', 't.id')
                ->join('retail_engagement_phases as p', 't.retail_engagement_phase_id', '=', 'p.id')
                ->whereIn('p.retail_engagement_id', $ids)
                ->groupBy('p.retail_engagement_id')
                ->select(
                    'p.retail_engagement_id as engagement_id',
                    DB::raw('count(s.id) as submission_count'),
                    DB::raw('MAX(s.submitted_at) as last_at')
                )
                ->get()
                ->keyBy('engagement_id');

            $formTaskCounts = DB::table('retail_engagement_tasks as t')
                ->join('retail_engagement_phases as p', 't.retail_engagement_phase_id', '=', 'p.id')
                ->join('retail_task_master_forms as f', 't.retail_task_master_id', '=', 'f.retail_task_master_id')
                ->whereIn('p.retail_engagement_id', $ids)
                ->groupBy('p.retail_engagement_id')
                ->select('p.retail_engagement_id as engagement_id', DB::raw('count(t.id) as form_task_count'))
                ->pluck('form_task_count', 'engagement_id');
        }

        $engagements->each(function ($e) use ($stats, $formTaskCounts) {
            $row = $stats->get($e->id);
            $e->setAttribute('submission_count', (int) ($row->submission_count ?? 0));
            $e->setAttribute('last_submission_at', $row && $row->last_at ? \Carbon\Carbon::parse($row->last_at) : null);
            $e->setAttribute('form_task_count', (int) ($formTaskCounts->get($e->id) ?? 0));
        });

        return view('retail.engagement.index', compact('engagements'));
    }

    public function create()
    {
        return view('retail.engagement.create', [
            'contacts'  => $this->loadActiveContacts(),
            'templates' => $this->loadActiveTemplates(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateEngagement($request);

        $template = RetailProject::with(['phases.phaseMaster', 'phases.tasks.taskMaster'])
            ->findOrFail($validated['retail_project_id']);

        DB::transaction(function () use ($validated, $template) {
            $engagement = RetailEngagement::create([
                'retail_contact_id'    => $validated['retail_contact_id'],
                'retail_project_id'    => $template->id,
                'name'                 => $validated['name'],
                'description'          => $validated['description'] ?? null,
                'estimated_start_date' => $validated['estimated_start_date'] ?? null,
                'estimated_end_date'   => $validated['estimated_end_date'] ?? null,
                'actual_start_date'    => $validated['actual_start_date'] ?? null,
                'actual_end_date'      => $validated['actual_end_date'] ?? null,
                'status'               => $validated['status'] ?? 'Confirmed',
                'notes'                => $validated['notes'] ?? null,
                'created_by'           => Auth::id(),
            ]);

            foreach ($template->phases as $tplPhase) {
                $phase = $engagement->phases()->create([
                    'retail_phase_master_id' => $tplPhase->retail_phase_master_id,
                    'sort_order'             => $tplPhase->sort_order,
                    'status'                 => 'Pending',
                ]);

                foreach ($tplPhase->tasks as $tplTask) {
                    $phase->tasks()->create([
                        'retail_task_master_id' => $tplTask->retail_task_master_id,
                        'is_dispatch'           => (bool) $tplTask->is_dispatch,
                        'is_bom'                => (bool) $tplTask->is_bom,
                        'sort_order'            => $tplTask->sort_order,
                        'status'                => 'Pending',
                    ]);
                }
            }
        });

        return redirect()->route('retail.engagements.index')
            ->with('success', 'Project Confirmed Successfully');
    }

    public function show($id)
    {
        $engagement = RetailEngagement::with([
            'contact',
            'template',
            'phases.phaseMaster',
            'phases.tasks.taskMaster.form',
            'assignedEmployee',
            'assignedContractor',
        ])->findOrFail($id);

        return view('retail.engagement.show', compact('engagement'));
    }

    public function edit($id)
    {
        $engagement = RetailEngagement::with(['contact', 'template'])->findOrFail($id);

        return view('retail.engagement.edit', [
            'engagement' => $engagement,
            'contacts'   => $this->loadActiveContacts(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $engagement = RetailEngagement::findOrFail($id);
        $validated = $this->validateEngagement($request, /* requireTemplate = */ false);

        $engagement->update([
            'retail_contact_id'    => $validated['retail_contact_id'],
            'name'                 => $validated['name'],
            'description'          => $validated['description'] ?? null,
            'estimated_start_date' => $validated['estimated_start_date'] ?? null,
            'estimated_end_date'   => $validated['estimated_end_date'] ?? null,
            'actual_start_date'    => $validated['actual_start_date'] ?? null,
            'actual_end_date'      => $validated['actual_end_date'] ?? null,
            'status'               => $validated['status'] ?? $engagement->status,
            'notes'                => $validated['notes'] ?? null,
        ]);

        return redirect()->route('retail.engagements.show', $engagement->id)
            ->with('success', 'Project Updated Successfully');
    }

    public function destroy($id)
    {
        $engagement = RetailEngagement::findOrFail($id);
        $engagement->delete();

        return redirect()->route('retail.engagements.index')
            ->with('success', 'Project Deleted Successfully');
    }

    public function showPhase($engagementId, $phaseId)
    {
        $engagement = RetailEngagement::with('contact')->findOrFail($engagementId);
        $phase = RetailEngagementPhase::with([
            'phaseMaster',
            'tasks.taskMaster.form',
            'tasks.submission',
            'tasks.assignedEmployee',
            'tasks.assignedContractor',
            'assignedEmployee',
            'assignedContractor',
        ])
            ->where('retail_engagement_id', $engagementId)
            ->findOrFail($phaseId);

        return view('retail.engagement.phase', compact('engagement', 'phase'));
    }

    public function updatePhase(Request $request, $engagementId, $phaseId)
    {
        $phase = RetailEngagementPhase::with(['tasks.taskMaster.form', 'tasks.submission'])
            ->where('retail_engagement_id', $engagementId)
            ->findOrFail($phaseId);

        $validated = $request->validate([
            'status'                  => 'required|in:Pending,In Progress,Completed,On Hold',
            'started_at'              => 'nullable|date',
            'ended_at'                => 'nullable|date|after_or_equal:started_at',
            'remarks'                 => 'nullable|string',
            'running_remarks'         => 'nullable|string',
            'tasks'                   => 'nullable|array',
            'tasks.*.id'              => 'required|integer',
            'tasks.*.status'          => 'required|in:Pending,In Progress,Completed,Skipped',
            'tasks.*.started_at'      => 'nullable|date',
            'tasks.*.ended_at'        => 'nullable|date|after_or_equal:tasks.*.started_at',
            'tasks.*.remarks'         => 'nullable|string',
            'tasks.*.running_remarks' => 'nullable|string',
        ]);

        // Enforce: a task must be "filled" before moving from Pending to
        // In Progress / Completed. What "filled" means depends on the task:
        //  - Dispatch task → at least one dispatch recorded (its data lives
        //    in retail_dispatches, not in a form submission).
        //  - BOM task      → a BOM selection captured (or a submission).
        //  - any other     → its task-master form has a submission.
        $taskMap = $phase->tasks->keyBy('id');
        $blocked = [];
        foreach ($validated['tasks'] ?? [] as $td) {
            $task = $taskMap->get((int) $td['id']);
            if (!$task) continue;
            $newStatus = $td['status'];
            if (!in_array($newStatus, ['In Progress', 'Completed'], true)) continue;

            $name = optional($task->taskMaster)->name ?? "Task #{$task->id}";

            if ($task->is_dispatch) {
                $hasDispatch = \App\Models\RetailDispatch::where('retail_engagement_task_id', $task->id)->exists();
                if (!$hasDispatch) {
                    $blocked[] = $name . ' (record at least one dispatch first)';
                }
                continue;
            }

            if ($task->is_bom) {
                $hasBom = $task->bomSelection()->exists() || (bool) $task->submission;
                if (!$hasBom) {
                    $blocked[] = $name . ' (create the BOM first)';
                }
                continue;
            }

            $hasSchema = optional(optional($task->taskMaster)->form)->hasFields() === true;
            if ($hasSchema && !$task->submission) {
                $blocked[] = $name;
            }
        }
        if (!empty($blocked)) {
            $message = count($blocked) === 1
                ? 'Please fill the form for "' . $blocked[0] . '" before changing its status.'
                : 'Please fill the form for the following tasks before changing their status: ' . implode(', ', $blocked) . '.';

            return back()
                ->withInput()
                ->with('error', $message)
                ->with('msg', $message)
                ->withErrors(['tasks' => $message]);
        }

        DB::transaction(function () use ($phase, $validated) {
            $phase->update([
                'status'          => $validated['status'],
                'started_at'      => $validated['started_at'] ?? null,
                'ended_at'        => $validated['ended_at'] ?? null,
                'remarks'         => $validated['remarks'] ?? null,
                'running_remarks' => $validated['running_remarks'] ?? null,
            ]);

            $taskMap = $phase->tasks->keyBy('id');
            foreach ($validated['tasks'] ?? [] as $taskData) {
                $task = $taskMap->get((int) $taskData['id']);
                if (!$task) {
                    continue;
                }

                $original = [
                    'status'          => $task->status,
                    'started_at'      => optional($task->started_at)->format('Y-m-d'),
                    'ended_at'        => optional($task->ended_at)->format('Y-m-d'),
                    'remarks'         => $task->remarks,
                    'running_remarks' => $task->running_remarks,
                ];

                $task->update([
                    'status'          => $taskData['status'],
                    'started_at'      => $taskData['started_at'] ?? null,
                    'ended_at'        => $taskData['ended_at'] ?? null,
                    'remarks'         => $taskData['remarks'] ?? null,
                    'running_remarks' => $taskData['running_remarks'] ?? null,
                ]);

                $this->recordTaskChanges($task, $original);
            }
        });

        return redirect()
            ->route('retail.engagements.phases.show', [$engagementId, $phaseId])
            ->with('success', 'Phase Updated Successfully');
    }

    private function recordTaskChanges(RetailEngagementTask $task, array $original): void
    {
        $labels = [
            'status'          => 'Status',
            'started_at'      => 'Start date',
            'ended_at'        => 'End date',
            'remarks'         => 'Final remarks',
            'running_remarks' => 'Running remarks',
        ];

        foreach ($labels as $field => $label) {
            $oldVal = $original[$field];
            $newVal = $task->{$field};
            if ($newVal instanceof \DateTimeInterface) {
                $newVal = $newVal->format('Y-m-d');
            }

            $oldNorm = (string) ($oldVal ?? '');
            $newNorm = (string) ($newVal ?? '');

            if ($oldNorm === $newNorm) {
                continue;
            }

            if (in_array($field, ['remarks', 'running_remarks'], true)) {
                $description = "{$label} updated";
            } else {
                $oldDisp = $oldNorm === '' ? '—' : $oldNorm;
                $newDisp = $newNorm === '' ? '—' : $newNorm;
                $description = "{$label} changed from {$oldDisp} to {$newDisp}";
            }

            RetailEngagementTaskHistory::create([
                'retail_engagement_task_id' => $task->id,
                'actor_id'                  => Auth::id(),
                'field'                     => $field,
                'old_value'                 => $oldNorm,
                'new_value'                 => $newNorm,
                'description'               => $description,
            ]);
        }
    }

    private function loadActiveContacts()
    {
        return RetailContact::where('status', 'Active')
            ->orderBy('first_name')->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name', 'phone', 'company_name']);
    }

    private function loadActiveTemplates()
    {
        return RetailProject::with([
            'phases.phaseMaster',
            'phases.tasks.taskMaster',
        ])
        ->where('status', 'Active')
        ->orderBy('name')
        ->get();
    }

    private function validateEngagement(Request $request, bool $requireTemplate = true): array
    {
        $rules = [
            'retail_contact_id'    => 'required|integer|exists:retail_contacts,id',
            'name'                 => 'required|string|max:255',
            'description'          => 'nullable|string',
            'estimated_start_date' => 'nullable|date',
            'estimated_end_date'   => 'nullable|date|after_or_equal:estimated_start_date',
            'actual_start_date'    => 'nullable|date',
            'actual_end_date'      => 'nullable|date|after_or_equal:actual_start_date',
            'status'               => 'nullable|in:Confirmed,In Progress,Completed,On Hold,Cancelled',
            'notes'                => 'nullable|string',
        ];

        if ($requireTemplate) {
            $rules['retail_project_id'] = 'required|integer|exists:retail_projects,id';
        }

        return $request->validate($rules);
    }
}
