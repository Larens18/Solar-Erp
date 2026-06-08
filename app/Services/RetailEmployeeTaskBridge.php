<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeTask;
use App\Models\EmployeeTaskHistory;
use App\Models\EmployeeTaskParticipant;
use App\Models\GovtSiteTask;
use App\Models\RetailEngagementTask;
use Carbon\Carbon;

/**
 * Keeps an employee's personal task board in sync with the project task
 * (retail engagement task OR government site task) they are assigned to.
 * When such a task is assigned to a task-management-enabled employee, a
 * Pending task is added to their list; reassigning/unassigning clears the
 * previous employee's still-Pending copy.
 */
class RetailEmployeeTaskBridge
{
    /** Retail engagement task → employee board. */
    public function syncEmployeeChange(RetailEngagementTask $task, ?int $oldEmployeeId, ?int $newEmployeeId, ?int $actorId): void
    {
        $this->sync('retail_engagement_task_id', $task->id, $oldEmployeeId, $newEmployeeId, $actorId, fn () => $this->retailMeta($task));
    }

    /** Government site task → employee board. */
    public function syncGovtEmployeeChange(GovtSiteTask $task, ?int $oldEmployeeId, ?int $newEmployeeId, ?int $actorId): void
    {
        $this->sync('govt_site_task_id', $task->id, $oldEmployeeId, $newEmployeeId, $actorId, fn () => $this->govtMeta($task));
    }

    // ------------------------------------------------------------------ core

    private function sync(string $linkColumn, int $taskId, ?int $oldEmployeeId, ?int $newEmployeeId, ?int $actorId, callable $meta): void
    {
        if ($oldEmployeeId && $oldEmployeeId !== $newEmployeeId) {
            $this->removePendingAutoTask($linkColumn, $taskId, $oldEmployeeId);
        }

        if (!$newEmployeeId) {
            return;
        }

        $employee = Employee::find($newEmployeeId);
        if (!$employee || !$employee->task_enabled || $employee->status !== 'Active') {
            return; // employee gone, inactive, or task management not enabled
        }

        $this->ensureAutoTask($linkColumn, $taskId, $employee, $actorId, $meta);
    }

    private function ensureAutoTask(string $linkColumn, int $taskId, Employee $employee, ?int $actorId, callable $meta): void
    {
        $exists = EmployeeTask::where($linkColumn, $taskId)->where('employee_id', $employee->id)->exists();
        if ($exists) {
            return;
        }

        [$title, $description, $dueDate] = $meta();

        $employeeTask = EmployeeTask::create([
            'employee_id'    => $employee->id,
            $linkColumn      => $taskId,
            'title'          => $title,
            'description'    => $description,
            'priority'       => 'Medium',
            'status'         => 'Pending',
            'scheduled_date' => Carbon::today()->toDateString(),
            'due_date'       => $dueDate,
            'assigned_by'    => $actorId,
            'created_by'     => $actorId,
        ]);

        EmployeeTaskHistory::create([
            'task_id'    => $employeeTask->id,
            'user_id'    => $actorId,
            'action'     => 'created',
            'to_status'  => 'Pending',
            'note'       => 'Auto-added from project assignment',
            'created_at' => now(),
        ]);

        $this->addParticipant($employeeTask->id, $actorId, $actorId);
        if ($employee->user_id) {
            $this->addParticipant($employeeTask->id, $employee->user_id, $actorId);
        }
    }

    private function removePendingAutoTask(string $linkColumn, int $taskId, int $employeeId): void
    {
        EmployeeTask::where($linkColumn, $taskId)
            ->where('employee_id', $employeeId)
            ->where('status', 'Pending')
            ->get()
            ->each(fn (EmployeeTask $t) => $t->delete());
    }

    private function addParticipant(int $taskId, ?int $userId, ?int $addedBy): void
    {
        if (!$userId) {
            return;
        }

        EmployeeTaskParticipant::firstOrCreate(
            ['task_id' => $taskId, 'user_id' => $userId],
            ['added_by' => $addedBy]
        );
    }

    // --------------------------------------------------------------- metadata

    /** @return array{0:string,1:?string,2:?string} [title, description, due_date] */
    private function retailMeta(RetailEngagementTask $task): array
    {
        $task->loadMissing(['taskMaster', 'phase.phaseMaster', 'phase.engagement']);
        $title      = optional($task->taskMaster)->name ?: ('Retail Task #' . $task->id);
        $engagement = optional($task->phase)->engagement;
        $phaseName  = optional(optional($task->phase)->phaseMaster)->name;

        $parts = [];
        if ($engagement) { $parts[] = 'Project: ' . $engagement->name; }
        if ($phaseName)  { $parts[] = 'Phase: ' . $phaseName; }

        return [$title, $parts ? implode(' · ', $parts) : null, optional($task->ended_at)->toDateString()];
    }

    /** @return array{0:string,1:?string,2:?string} [title, description, due_date] */
    private function govtMeta(GovtSiteTask $task): array
    {
        $task->loadMissing(['taskMaster', 'phase.phaseMaster', 'phase.site.project']);
        $title     = optional($task->taskMaster)->name ?: ('Govt Task #' . $task->id);
        $site      = optional($task->phase)->site;
        $project   = optional($site)->project;
        $phaseName = optional(optional($task->phase)->phaseMaster)->name;

        $parts = [];
        if ($project) { $parts[] = 'Project: ' . $project->name; }
        if ($site)    { $parts[] = 'Site: ' . $site->name; }
        if ($phaseName) { $parts[] = 'Phase: ' . $phaseName; }

        return [$title, $parts ? implode(' · ', $parts) : null, optional($task->ended_at)->toDateString()];
    }
}
