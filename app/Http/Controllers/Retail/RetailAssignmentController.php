<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\Contractor;
use App\Models\Employee;
use App\Models\RetailAssignmentLog;
use App\Models\RetailEngagement;
use App\Models\RetailEngagementPhase;
use App\Models\RetailEngagementTask;
use App\Models\User;
use App\Services\RetailAssignmentService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Side-panel Employee / Contractor assignment + tracking for the retail
 * work levels (project / phase / task).
 */
class RetailAssignmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
    }

    private const TYPES = [
        'engagement' => RetailEngagement::class,
        'phase'      => RetailEngagementPhase::class,
        'task'       => RetailEngagementTask::class,
        // Government levels (same polymorphic assignment infrastructure).
        'govt-site'  => \App\Models\GovtSite::class,
        'govt-phase' => \App\Models\GovtSitePhase::class,
        'govt-task'  => \App\Models\GovtSiteTask::class,
    ];

    /** Current assignment + full timeline + dropdown options for one level. */
    public function show(string $type, int $id): JsonResponse
    {
        $model = $this->resolve($type, $id);

        return response()->json([
            'ok'      => true,
            'type'    => $type,
            'id'      => $model->getKey(),
            'label'   => $this->label($type, $model),
            'current' => $this->currentPayload($model),
            'logs'    => $this->logsPayload($model),
            'options' => $this->options(),
        ]);
    }

    /** Set (or clear) the employee + contractor for one level. */
    public function update(Request $request, string $type, int $id, RetailAssignmentService $service): JsonResponse
    {
        $model = $this->resolve($type, $id);

        $validated = $request->validate([
            'assigned_employee_id'   => ['nullable', 'integer', 'exists:employees,id',
                // Block assigning an INACTIVE employee, but allow keeping the one
                // already assigned (so unrelated edits, e.g. the contractor, work).
                function ($attr, $value, $fail) use ($model) {
                    if (!$value || (int) $value === (int) $model->assigned_employee_id) {
                        return;
                    }
                    if (!Employee::where('id', $value)->where('status', 'Active')->exists()) {
                        $fail('That employee is inactive and cannot be assigned.');
                    }
                },
            ],
            'assigned_contractor_id' => 'nullable|integer|exists:contractors,id',
        ]);

        $service->apply(
            $model,
            $validated['assigned_employee_id'] ?? null,
            $validated['assigned_contractor_id'] ?? null,
            Auth::id()
        );

        $model->refresh();

        return response()->json([
            'ok'      => true,
            'message' => 'Assignment updated.',
            'current' => $this->currentPayload($model),
            'logs'    => $this->logsPayload($model),
        ]);
    }

    // ----------------------------------------------------------------- helpers

    private function resolve(string $type, int $id): Model
    {
        abort_unless(isset(self::TYPES[$type]), 404, 'Unknown assignment level.');

        return self::TYPES[$type]::findOrFail($id);
    }

    private function label(string $type, Model $model): string
    {
        return match ($type) {
            'engagement' => $model->name ?? 'Project',
            'phase'      => optional($model->phaseMaster)->name ?? 'Phase',
            'task'       => optional($model->taskMaster)->name ?? 'Task',
            'govt-site'  => $model->name ?? 'Site',
            'govt-phase' => optional($model->phaseMaster)->name ?? 'Phase',
            'govt-task'  => optional($model->taskMaster)->name ?? 'Task',
            default      => 'Item',
        };
    }

    private function currentPayload(Model $model): array
    {
        $emp = $model->assigned_employee_id ? Employee::find($model->assigned_employee_id) : null;
        $con = $model->assigned_contractor_id ? Contractor::withTrashed()->find($model->assigned_contractor_id) : null;

        // "Since" + "for how long" for the open period of each kind.
        $empOpen = $this->openLog($model, RetailAssignmentLog::KIND_EMPLOYEE);
        $conOpen = $this->openLog($model, RetailAssignmentLog::KIND_CONTRACTOR);

        return [
            'employee' => $emp ? [
                'id'        => $emp->id,
                'name'      => $emp->full_name ?: ('Employee #' . $emp->id),
                'since'     => optional($empOpen?->assigned_at)->toIso8601String(),
                'since_h'   => optional($empOpen?->assigned_at)->format('d M Y, g:i A'),
                'elapsed'   => $empOpen ? $empOpen->assigned_at->diffForHumans(null, true) : null,
            ] : null,
            'contractor' => $con ? [
                'id'        => $con->id,
                'name'      => $con->name ?: ('Contractor #' . $con->id),
                'since'     => optional($conOpen?->assigned_at)->toIso8601String(),
                'since_h'   => optional($conOpen?->assigned_at)->format('d M Y, g:i A'),
                'elapsed'   => $conOpen ? $conOpen->assigned_at->diffForHumans(null, true) : null,
            ] : null,
        ];
    }

    private function openLog(Model $model, string $kind): ?RetailAssignmentLog
    {
        return RetailAssignmentLog::where('assignable_type', $model->getMorphClass())
            ->where('assignable_id', $model->getKey())
            ->where('assignee_kind', $kind)
            ->whereNull('released_at')
            ->whereNotNull('assignee_id')
            ->latest('assigned_at')
            ->first();
    }

    private function logsPayload(Model $model): array
    {
        $logs = $model->assignmentLogs()->get();

        // Resolve names in bulk.
        $empIds = $logs->whereIn('assignee_kind', [RetailAssignmentLog::KIND_EMPLOYEE])
            ->pluck('assignee_id')->merge($logs->pluck('previous_assignee_id'))->filter()->unique();
        $conIds = $logs->where('assignee_kind', RetailAssignmentLog::KIND_CONTRACTOR)
            ->pluck('assignee_id')->merge($logs->pluck('previous_assignee_id'))->filter()->unique();

        $employees   = Employee::whereIn('id', $empIds)->get()->keyBy('id');
        $contractors = Contractor::withTrashed()->whereIn('id', $conIds)->get()->keyBy('id');
        $actors      = User::whereIn('id', $logs->pluck('assigned_by')->filter()->unique())
            ->get(['id', 'first_name', 'last_name', 'email'])->keyBy('id');

        $nameFor = function (?int $id, string $kind) use ($employees, $contractors) {
            if (!$id) return null;
            if ($kind === RetailAssignmentLog::KIND_CONTRACTOR) {
                return optional($contractors->get($id))->name ?? ('Contractor #' . $id);
            }
            $e = $employees->get($id);
            return $e ? ($e->full_name ?: ('Employee #' . $id)) : ('Employee #' . $id);
        };

        return $logs->map(function (RetailAssignmentLog $log) use ($actors, $nameFor) {
            $actor = $log->assigned_by ? $actors->get($log->assigned_by) : null;
            $isPeriod = $log->action !== 'unassigned' && $log->assignee_id;
            $end = $log->released_at ?? now();

            return [
                'id'            => $log->id,
                'kind'          => $log->assignee_kind,
                'action'        => $log->action,
                'assignee'      => $nameFor($log->assignee_id, $log->assignee_kind),
                'previous'      => $nameFor($log->previous_assignee_id, $log->assignee_kind),
                'by'            => $actor
                    ? (trim(($actor->first_name ?? '') . ' ' . ($actor->last_name ?? '')) ?: $actor->email)
                    : 'System',
                'at'            => $log->assigned_at?->toIso8601String(),
                'at_h'          => $log->assigned_at?->format('d M Y, g:i A'),
                'ongoing'       => $isPeriod && $log->released_at === null,
                'duration'      => $isPeriod ? $log->assigned_at->diffForHumans($end, true) : null,
            ];
        })->values()->all();
    }

    private function options(): array
    {
        return [
            'employees' => Employee::where('status', 'Active')
                ->orderBy('first_name')->orderBy('last_name')
                ->get(['id', 'first_name', 'last_name'])
                ->map(fn ($e) => ['id' => $e->id, 'name' => $e->full_name ?: ('Employee #' . $e->id)])
                ->values(),
            'contractors' => Contractor::orderBy('name')
                ->get(['id', 'name'])
                ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name ?: ('Contractor #' . $c->id)])
                ->values(),
        ];
    }
}
