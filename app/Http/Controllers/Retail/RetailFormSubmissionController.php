<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\RetailEngagement;
use App\Models\RetailEngagementTaskFormSubmission;
use App\Models\RetailProject;
use App\Services\FormDataSourceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RetailFormSubmissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-FormSubmission-Index', ['only' => ['index']]);
        $this->middleware('permission:Retail-FormSubmission-View', ['only' => ['show']]);
    }

    /**
     * Top-level index — one card per project (engagement) with submission
     * counts + filters.
     */
    public function index(Request $request)
    {
        $query = RetailEngagement::query()->with(['contact', 'template']);

        // Filters
        if ($request->filled('q')) {
            $term = trim($request->q);
            $query->where(function ($w) use ($term) {
                $w->where('name', 'like', "%{$term}%")
                    ->orWhereHas('contact', function ($c) use ($term) {
                        $c->where('first_name', 'like', "%{$term}%")
                            ->orWhere('last_name', 'like', "%{$term}%")
                            ->orWhere('phone', 'like', "%{$term}%");
                    });
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('template_id')) {
            $query->where('retail_project_id', $request->template_id);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('only_with_submissions')) {
            $query->whereHas('phases.tasks.submission');
        }

        $engagements = $query->orderByDesc('id')->get();

        // Compute submission counts + last submission per engagement (one
        // round-trip each so we don't N+1 across cards).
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

            // How many tasks in this engagement *have* a form attached — used
            // to render a "X / Y forms submitted" progress chip on each card.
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

        // Flat submissions list (for the "List" tab). Same filters where they
        // make sense, scoped by the matched engagement ids.
        $listQuery = RetailEngagementTaskFormSubmission::query()
            ->with([
                'submitter',
                'task.taskMaster',
                'task.phase.phaseMaster',
                'task.phase.engagement.contact',
            ])
            ->whereIn(
                'retail_engagement_task_id',
                DB::table('retail_engagement_tasks as t')
                    ->join('retail_engagement_phases as p', 't.retail_engagement_phase_id', '=', 'p.id')
                    ->whereIn('p.retail_engagement_id', $ids->isEmpty() ? [0] : $ids)
                    ->pluck('t.id')
            );

        if ($request->filled('from')) {
            $listQuery->whereDate('submitted_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $listQuery->whereDate('submitted_at', '<=', $request->to);
        }

        $submissions = $listQuery->latest('submitted_at')->paginate(25)->withQueryString();

        return view('retail.form_submission.index', [
            'engagements' => $engagements,
            'submissions' => $submissions,
            'templates'   => RetailProject::orderBy('name')->get(['id', 'name']),
            'statuses'    => ['Confirmed', 'In Progress', 'Completed', 'On Hold', 'Cancelled'],
            'filters'     => $request->only(['q', 'status', 'template_id', 'from', 'to', 'only_with_submissions']),
        ]);
    }

    /**
     * Project detail view — phase tabs with the form submissions made on
     * tasks under each phase.
     */
    public function project($engagementId, FormDataSourceService $sources)
    {
        $engagement = RetailEngagement::with([
            'contact',
            'template',
            'phases.phaseMaster',
            'phases.tasks.taskMaster.form',
            'phases.tasks.submission.submitter',
            'phases.tasks.bomSelection.bomMaster',
            'phases.tasks.bomSelection.items.item',
            'phases.tasks.bomSelection.items.kit',
        ])->findOrFail($engagementId);

        // Build a serialisable list of phases → tasks → submission rows. We
        // pre-resolve lookup labels and BOM payloads here so the front-end
        // can render the detail modal without further round-trips.
        $phases = $engagement->phases
            ->sortBy('sort_order')
            ->values()
            ->map(function ($phase) use ($sources) {
                $taskRows = $phase->tasks
                    ->sortBy('sort_order')
                    ->values()
                    ->map(function ($task) use ($sources) {
                        $taskMaster = $task->taskMaster;
                        $schema     = optional(optional($taskMaster)->form)->schema ?? [];
                        $sub        = $task->submission;

                        if (!$sub) {
                            return null; // skip tasks with no submission
                        }

                        $data   = $sub->data ?? [];
                        $labels = $this->resolveLabels($schema, $data, $sources);
                        $bom    = $this->bomPayload($task->bomSelection);

                        return [
                            'task_id'       => $task->id,
                            'task_name'     => $taskMaster?->name ?? '—',
                            'task_status'   => $task->status,
                            'submission' => [
                                'id'            => $sub->id,
                                'submitter'     => $sub->submitter
                                    ? trim(($sub->submitter->first_name ?? '') . ' ' . ($sub->submitter->last_name ?? '')) ?: $sub->submitter->email
                                    : null,
                                'submitted_at'  => optional($sub->submitted_at)->format('d M Y, h:i A'),
                                'submitted_iso' => optional($sub->submitted_at)?->toIso8601String(),
                                'humans'        => optional($sub->submitted_at)?->diffForHumans(),
                                'schema'        => $schema,
                                'data'          => $data,
                                'labels'        => $labels,
                                'bom'           => $bom,
                            ],
                        ];
                    })
                    ->filter()
                    ->values();

                return [
                    'phase_id'       => $phase->id,
                    'phase_name'     => optional($phase->phaseMaster)->name ?? 'Phase',
                    'phase_status'   => $phase->status,
                    'task_count'     => $phase->tasks->count(),
                    'submitted_count' => $taskRows->count(),
                    'tasks'          => $taskRows,
                ];
            });

        return view('retail.form_submission.project', [
            'engagement' => $engagement,
            'phases'     => $phases,
        ]);
    }

    private function resolveLabels(array $schema, array $data, FormDataSourceService $sources): array
    {
        $labels = [];
        foreach ($schema as $field) {
            $type = $field['type'] ?? null;
            $key  = $field['key']  ?? null;
            $src  = $field['source'] ?? null;
            if (!$key || !$src) continue;

            if ($type === 'lookup' && !empty($data[$key])) {
                $r = $sources->resolve($src, [(int) $data[$key]])->first();
                if ($r) $labels[$key] = $r['label'];
            } elseif ($type === 'lookup_multi' && !empty($data[$key]) && is_array($data[$key])) {
                $rs = $sources->resolve($src, array_map('intval', $data[$key]));
                $labels[$key] = $rs->pluck('label')->all();
            }
        }
        return $labels;
    }

    private function bomPayload($bomSelection): ?array
    {
        if (!$bomSelection) return null;
        return [
            'master' => $bomSelection->bomMaster?->name,
            'notes'  => $bomSelection->notes,
            'items'  => $bomSelection->items->map(fn ($i) => [
                'type'   => $i->ref_type,
                'label'  => $i->refLabel(),
                'qty'    => (float) $i->qty,
                'remark' => (string) ($i->remark ?? ''),
            ])->values()->all(),
        ];
    }
}
