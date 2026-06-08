<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeTask;
use App\Models\EmployeeTaskHistory;
use App\Models\EmployeeTaskMessage;
use App\Models\EmployeeTaskParticipant;
use App\Models\EmployeeTaskRead;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeTaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-EmployeeManagement');
        $this->middleware('permission:EmployeeTaskMgmt-Index', ['only' => ['index', 'board']]);
        $this->middleware('permission:EmployeeTaskMgmt-Create', ['only' => ['store', 'sendMessage']]);
        $this->middleware('permission:EmployeeTaskMgmt-Edit', ['only' => ['update', 'updateStatus']]);
        $this->middleware('permission:EmployeeTaskMgmt-View', ['only' => ['show', 'history', 'messages', 'markRead']]);
        $this->middleware('permission:EmployeeTaskMgmt-Delete', ['only' => ['delete', 'restore']]);
    }

    public function index()
    {
        $today = Carbon::today()->toDateString();

        $employees = Employee::where('status', 'Active')
            ->where('task_enabled', true)
            ->with('department')
            ->withCount([
                'tasks as todays_count' => fn ($q) => $q->whereDate('scheduled_date', $today),
                'tasks as pending_count' => fn ($q) => $q->where('status', 'Pending'),
                'tasks as in_progress_count' => fn ($q) => $q->where('status', 'In Progress'),
                'tasks as completed_today_count' => fn ($q) => $q->where('status', 'Completed')->whereDate('completed_at', $today),
            ])
            ->orderBy('first_name')
            ->get();

        return view('employee.tasks.index', compact('employees', 'today'));
    }

    public function board($employeeId, Request $request)
    {
        $employee = Employee::with('department')->findOrFail($employeeId);

        if (!$employee->task_enabled) {
            return redirect()->route('employee.tasks.index')
                ->with('error', 'Task management is not enabled for this employee.');
        }

        $date = $request->query('date')
            ? Carbon::parse($request->query('date'))->toDateString()
            : Carbon::today()->toDateString();

        $tasks = EmployeeTask::with(['assignedBy', 'creator'])
            ->where('employee_id', $employee->id)
            ->whereDate('scheduled_date', $date)
            ->orderBy('priority')
            ->orderBy('created_at')
            ->get();

        $grouped = collect(EmployeeTask::STATUSES)->mapWithKeys(function ($s) use ($tasks) {
            return [$s => $tasks->where('status', $s)->values()];
        });

        // Soft-deleted tasks for this employee/date — shown read-only with their
        // deletion remark + who deleted them.
        $deletedTasks = EmployeeTask::onlyTrashed()
            ->with(['deletedBy', 'assignedBy'])
            ->where('employee_id', $employee->id)
            ->whereDate('scheduled_date', $date)
            ->orderByDesc('deleted_at')
            ->get();

        // Build a 7-day timeline (3 before, today, 3 after the selected date)
        $base    = Carbon::parse($date);
        $timeline = collect(range(-3, 3))->map(fn ($delta) => $base->copy()->addDays($delta));

        return view('employee.tasks.board', compact('employee', 'date', 'grouped', 'timeline', 'deletedTasks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id'    => ['required', \Illuminate\Validation\Rule::exists('employees', 'id')
                ->where('status', 'Active')->where('task_enabled', true)],
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'priority'       => 'nullable|in:Low,Medium,High',
            'status'         => 'nullable|in:Pending,In Progress,Completed,Skipped',
            'scheduled_date' => 'nullable|date',
            'due_date'       => 'nullable|date',
        ], [
            'employee_id.exists' => 'Tasks can only be assigned to an active, task-enabled employee.',
        ]);

        $task = DB::transaction(function () use ($data) {
            $task = EmployeeTask::create([
                'employee_id'    => $data['employee_id'],
                'title'          => $data['title'],
                'description'    => $data['description'] ?? null,
                'priority'       => $data['priority'] ?? 'Medium',
                'status'         => $data['status'] ?? 'Pending',
                'scheduled_date' => $data['scheduled_date'] ?? Carbon::today()->toDateString(),
                'due_date'       => $data['due_date'] ?? null,
                'assigned_by'    => Auth::id(),
                'created_by'     => Auth::id(),
            ]);

            EmployeeTaskHistory::create([
                'task_id'    => $task->id,
                'user_id'    => Auth::id(),
                'action'     => 'created',
                'to_status'  => $task->status,
                'note'       => 'Task created',
                'created_at' => now(),
            ]);

            $this->addParticipant($task->id, Auth::id(), Auth::id());
            $assigneeUserId = optional(Employee::find($task->employee_id))->user_id;
            if ($assigneeUserId) {
                $this->addParticipant($task->id, $assigneeUserId, Auth::id());
            }

            return $task;
        });

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'task' => $this->presentTask($task->fresh(['assignedBy', 'creator']))]);
        }

        return redirect()
            ->route('employee.tasks.board', $task->employee_id)
            ->with('success', 'Task added successfully');
    }

    public function update(Request $request, $taskId)
    {
        $task = EmployeeTask::findOrFail($taskId);

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'priority'       => 'nullable|in:Low,Medium,High',
            'scheduled_date' => 'nullable|date',
            'due_date'       => 'nullable|date',
        ]);

        $changes = [];
        foreach (['title', 'description', 'priority', 'scheduled_date', 'due_date'] as $field) {
            if (array_key_exists($field, $data) && (string)$task->{$field} !== (string)$data[$field]) {
                $changes[] = $field;
            }
        }

        DB::transaction(function () use ($task, $data, $changes) {
            $task->update($data);

            if (!empty($changes)) {
                EmployeeTaskHistory::create([
                    'task_id'    => $task->id,
                    'user_id'    => Auth::id(),
                    'action'     => 'updated',
                    'note'       => 'Updated: ' . implode(', ', $changes),
                    'created_at' => now(),
                ]);
            }
        });

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'task' => $this->presentTask($task->fresh(['assignedBy', 'creator']))]);
        }

        return back()->with('success', 'Task updated successfully');
    }

    /** Soft-delete a task, recording who deleted it and the reason. */
    public function delete(Request $request, $taskId)
    {
        $task = EmployeeTask::findOrFail($taskId);

        $data = $request->validate([
            'deletion_remark' => 'required|string|max:1000',
        ], [
            'deletion_remark.required' => 'Please provide a reason for deleting this task.',
        ]);

        DB::transaction(function () use ($task, $data) {
            $task->forceFill([
                'deletion_remark' => $data['deletion_remark'],
                'deleted_by'      => Auth::id(),
            ])->save();

            EmployeeTaskHistory::create([
                'task_id'    => $task->id,
                'user_id'    => Auth::id(),
                'action'     => 'deleted',
                'note'       => 'Deleted: ' . $data['deletion_remark'],
                'created_at' => now(),
            ]);

            $task->delete(); // soft delete
        });

        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Task deleted.');
    }

    /** Restore a soft-deleted task (clears the deletion metadata). */
    public function restore(Request $request, $taskId)
    {
        $task = EmployeeTask::onlyTrashed()->findOrFail($taskId);

        DB::transaction(function () use ($task) {
            $task->restore();
            $task->forceFill(['deletion_remark' => null, 'deleted_by' => null])->save();

            EmployeeTaskHistory::create([
                'task_id'    => $task->id,
                'user_id'    => Auth::id(),
                'action'     => 'restored',
                'note'       => 'Task restored',
                'created_at' => now(),
            ]);
        });

        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Task restored.');
    }

    public function updateStatus(Request $request, $taskId)
    {
        $data = $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed,Skipped',
        ]);

        $task = EmployeeTask::findOrFail($taskId);
        $from = $task->status;
        $to   = $data['status'];

        if ($from === $to) {
            return response()->json(['ok' => true, 'task' => $this->presentTask($task->fresh())]);
        }

        DB::transaction(function () use ($task, $from, $to) {
            $task->status = $to;
            if ($to === 'Completed') {
                $task->completed_at = now();
            } elseif ($from === 'Completed') {
                $task->completed_at = null;
            }
            $task->save();

            EmployeeTaskHistory::create([
                'task_id'     => $task->id,
                'user_id'     => Auth::id(),
                'action'      => 'status_changed',
                'from_status' => $from,
                'to_status'   => $to,
                'note'        => "Status: {$from} → {$to}",
                'created_at'  => now(),
            ]);
        });

        return response()->json(['ok' => true, 'task' => $this->presentTask($task->fresh())]);
    }

    public function show($taskId)
    {
        $task = EmployeeTask::with(['employee.department', 'assignedBy', 'creator'])
            ->findOrFail($taskId);

        return response()->json([
            'ok'   => true,
            'task' => $this->presentTask($task, true),
        ]);
    }

    public function history($taskId)
    {
        $task = EmployeeTask::findOrFail($taskId);
        $items = $task->histories()->with('user')->get()->map(function ($h) {
            return [
                'id'          => $h->id,
                'action'      => $h->action,
                'from_status' => $h->from_status,
                'to_status'   => $h->to_status,
                'note'        => $h->note,
                'user_name'   => $h->user ? trim(($h->user->first_name ?? '') . ' ' . ($h->user->last_name ?? '')) : 'System',
                'created_at'  => $h->created_at?->format('d M Y, h:i A'),
                'created_diff' => $h->created_at?->diffForHumans(),
            ];
        });

        return response()->json(['ok' => true, 'data' => $items]);
    }

    public function messages($taskId)
    {
        $task = EmployeeTask::findOrFail($taskId);
        $items = $task->messages()->with('user')->get()->map(function ($m) {
            return [
                'id'         => $m->id,
                'body'       => $m->body,
                'mentions'   => $m->mentions ?? [],
                'user_id'    => $m->user_id,
                'user_name'  => $m->user ? trim(($m->user->first_name ?? '') . ' ' . ($m->user->last_name ?? '')) : 'Unknown',
                'is_me'      => $m->user_id === Auth::id(),
                'created_at' => $m->created_at?->format('d M Y, h:i A'),
                'created_diff' => $m->created_at?->diffForHumans(),
            ];
        });

        return response()->json(['ok' => true, 'data' => $items]);
    }

    public function sendMessage(Request $request, $taskId)
    {
        $data = $request->validate([
            'body'     => 'required|string',
            'mentions' => 'nullable|array',
        ]);

        $task = EmployeeTask::findOrFail($taskId);

        $message = EmployeeTaskMessage::create([
            'task_id'    => $task->id,
            'user_id'    => Auth::id(),
            'body'       => $data['body'],
            'mentions'   => $data['mentions'] ?? null,
            'created_at' => now(),
        ]);

        $message->load('user');

        // Sender becomes a participant
        $this->addParticipant($task->id, Auth::id(), Auth::id());

        // Resolve @mentioned employees → their linked user_id and add as participants.
        // Only active, task-enabled employees can be pulled into the chat.
        if (!empty($data['mentions'])) {
            $employeeIds = collect($data['mentions'])->pluck('id')->filter()->unique()->all();
            if (!empty($employeeIds)) {
                $userIds = Employee::whereIn('id', $employeeIds)
                    ->where('status', 'Active')->where('task_enabled', true)
                    ->whereNotNull('user_id')->pluck('user_id');
                foreach ($userIds as $uid) {
                    $this->addParticipant($task->id, $uid, Auth::id());
                }
            }
        }

        // Mark the sender's own read cursor up to this message
        $this->markReadCursor($task->id, Auth::id(), $message->id);

        return response()->json([
            'ok'      => true,
            'message' => [
                'id'         => $message->id,
                'body'       => $message->body,
                'mentions'   => $message->mentions ?? [],
                'user_id'    => $message->user_id,
                'user_name'  => trim(($message->user->first_name ?? '') . ' ' . ($message->user->last_name ?? '')),
                'is_me'      => true,
                'created_at' => $message->created_at?->format('d M Y, h:i A'),
                'created_diff' => $message->created_at?->diffForHumans(),
            ],
        ]);
    }

    public function markRead($taskId)
    {
        $task = EmployeeTask::findOrFail($taskId);
        $latestId = EmployeeTaskMessage::where('task_id', $task->id)->max('id');

        $this->markReadCursor($task->id, Auth::id(), $latestId);

        return response()->json(['ok' => true, 'last_read_message_id' => $latestId]);
    }

    private function addParticipant(int $taskId, ?int $userId, ?int $addedBy): void
    {
        if (!$userId) return;

        EmployeeTaskParticipant::firstOrCreate(
            ['task_id' => $taskId, 'user_id' => $userId],
            ['added_by' => $addedBy]
        );
    }

    private function markReadCursor(int $taskId, int $userId, ?int $messageId): void
    {
        EmployeeTaskRead::updateOrCreate(
            ['task_id' => $taskId, 'user_id' => $userId],
            [
                'last_read_message_id' => $messageId,
                'last_read_at'         => now(),
            ]
        );
    }

    private function presentTask(EmployeeTask $task, bool $detail = false): array
    {
        $base = [
            'id'             => $task->id,
            'employee_id'    => $task->employee_id,
            'title'          => $task->title,
            'description'    => $task->description,
            'priority'       => $task->priority,
            'status'         => $task->status,
            'scheduled_date' => optional($task->scheduled_date)->format('Y-m-d'),
            'due_date'       => optional($task->due_date)->format('Y-m-d'),
            'completed_at'   => optional($task->completed_at)->format('d M Y, h:i A'),
        ];

        if ($detail) {
            $base['employee_name'] = $task->employee ? trim($task->employee->first_name . ' ' . $task->employee->last_name) : null;
            $base['department']    = $task->employee?->department?->name;
            $base['assigned_by']   = $task->assignedBy ? trim(($task->assignedBy->first_name ?? '') . ' ' . ($task->assignedBy->last_name ?? '')) : null;
            $base['created_by']    = $task->creator ? trim(($task->creator->first_name ?? '') . ' ' . ($task->creator->last_name ?? '')) : null;
            $base['created_at']    = $task->created_at?->format('d M Y, h:i A');
        }

        return $base;
    }
}
