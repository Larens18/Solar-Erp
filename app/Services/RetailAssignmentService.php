<?php

namespace App\Services;

use App\Models\GovtSiteTask;
use App\Models\RetailAssignmentLog;
use App\Models\RetailEngagementTask;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Applies Employee / Contractor assignment changes to a retail work level
 * (engagement / phase / task) and records each change as an open/closed
 * period in retail_assignment_logs.
 */
class RetailAssignmentService
{
    public function __construct(private RetailEmployeeTaskBridge $employeeTaskBridge)
    {
    }

    /**
     * Set the desired employee + contractor for a level. Pass null for either
     * to leave it unassigned. Only actual changes are logged.
     */
    public function apply(Model $assignable, ?int $employeeId, ?int $contractorId, ?int $actorId): void
    {
        DB::transaction(function () use ($assignable, $employeeId, $contractorId, $actorId) {
            $empChange = $this->applyKind($assignable, RetailAssignmentLog::KIND_EMPLOYEE, 'assigned_employee_id', $employeeId, $actorId);
            $this->applyKind($assignable, RetailAssignmentLog::KIND_CONTRACTOR, 'assigned_contractor_id', $contractorId, $actorId);

            // Assigning a TASK to an employee mirrors it onto that employee's
            // personal task board (if they have task management enabled).
            if ($empChange['changed'] && $assignable instanceof RetailEngagementTask) {
                $this->employeeTaskBridge->syncEmployeeChange(
                    $assignable, $empChange['old'], $empChange['new'], $actorId
                );
            } elseif ($empChange['changed'] && $assignable instanceof GovtSiteTask) {
                $this->employeeTaskBridge->syncGovtEmployeeChange(
                    $assignable, $empChange['old'], $empChange['new'], $actorId
                );
            }
        });
    }

    /**
     * @return array{old: int|null, new: int|null, changed: bool}
     */
    private function applyKind(Model $assignable, string $kind, string $column, ?int $newId, ?int $actorId): array
    {
        $currentId = $assignable->{$column} ? (int) $assignable->{$column} : null;
        $newId = $newId ?: null;

        if ($currentId === $newId) {
            return ['old' => $currentId, 'new' => $newId, 'changed' => false];
        }

        // Close the currently-open period for this kind (if any).
        RetailAssignmentLog::where('assignable_type', $assignable->getMorphClass())
            ->where('assignable_id', $assignable->getKey())
            ->where('assignee_kind', $kind)
            ->whereNull('released_at')
            ->whereNotNull('assignee_id')
            ->update(['released_at' => now()]);

        $action = $newId === null
            ? 'unassigned'
            : ($currentId === null ? 'assigned' : 'reassigned');

        RetailAssignmentLog::create([
            'assignable_type'      => $assignable->getMorphClass(),
            'assignable_id'        => $assignable->getKey(),
            'assignee_kind'        => $kind,
            'assignee_id'          => $newId,
            'previous_assignee_id' => $currentId,
            'action'               => $action,
            'assigned_by'          => $actorId,
            'assigned_at'          => now(),
            // An "unassigned" marker is an instantaneous event, not a period.
            'released_at'          => $newId === null ? now() : null,
        ]);

        $assignable->forceFill([$column => $newId])->save();

        return ['old' => $currentId, 'new' => $newId, 'changed' => true];
    }
}
