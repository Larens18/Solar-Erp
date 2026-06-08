<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeTask;
use App\Models\EmployeeTaskHistory;
use App\Models\EmployeeTaskMessage;
use App\Models\EmployeeTaskParticipant;
use App\Models\EmployeeTaskRead;
use App\Services\MentionableService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeTaskApiController extends Controller
{
    /* ============================================================
     |  Auth helpers
     | ============================================================ */

    private function currentUser()
    {
        return Auth::user();
    }

    private function currentEmployee(): ?Employee
    {
        $user = $this->currentUser();
        if (!$user) return null;

        return Employee::with('department')->where('user_id', $user->id)->first();
    }

    private function isAdmin(): bool
    {
        $user = $this->currentUser();
        return $user ? $user->hasAnyRole(['Super Admin', 'Admin', 'HR Manager']) : false;
    }

    private function requireEmployee(): ?JsonResponse
    {
        if (!$this->currentEmployee()) {
            return $this->fail('No employee profile is linked to this account.', 403);
        }
        return null;
    }

    private function canActOnTask(EmployeeTask $task): bool
    {
        if ($this->isAdmin()) return true;

        $emp = $this->currentEmployee();
        return $emp && $emp->id === $task->employee_id;
    }

    private function canChatOnTask(EmployeeTask $task): bool
    {
        if ($this->canActOnTask($task)) return true;

        $userId = Auth::id();
        return EmployeeTaskParticipant::where('task_id', $task->id)
            ->where('user_id', $userId)
            ->exists();
    }

    /* ============================================================
     |  Profile
     | ============================================================ */

    public function me(): JsonResponse
    {
        if ($r = $this->requireEmployee()) return $r;
        $emp = $this->currentEmployee();

        return $this->ok([
            'employee'  => $this->presentEmployee($emp),
            'is_admin'  => $this->isAdmin(),
            'roles'     => $this->currentUser()->getRoleNames(),
        ]);
    }

    /* ============================================================
     |  Tasks
     | ============================================================ */

    public function index(Request $request): JsonResponse
    {
        if ($r = $this->requireEmployee()) return $r;

        $request->validate([
            'date'   => 'nullable|date',
            'status' => 'nullable|in:Pending,In Progress,Completed,Skipped',
            'view'   => 'nullable|in:board,list',
        ]);

        $emp  = $this->currentEmployee();
        $date = $request->query('date')
            ? Carbon::parse($request->query('date'))->toDateString()
            : Carbon::today()->toDateString();

        $query = EmployeeTask::with(['assignedBy', 'creator'])
            ->where('employee_id', $emp->id)
            ->whereDate('scheduled_date', $date);

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $tasks = $query->orderByRaw("FIELD(priority, 'High', 'Medium', 'Low')")
            ->orderBy('created_at')
            ->get();

        $view = $request->query('view', 'board');
        if ($view === 'board') {
            $grouped = collect(EmployeeTask::STATUSES)->mapWithKeys(function ($s) use ($tasks) {
                return [$s => $tasks->where('status', $s)->values()->map(fn ($t) => $this->presentTask($t))];
            });

            return $this->ok([
                'date'    => $date,
                'columns' => $grouped,
                'totals'  => [
                    'Pending'     => $tasks->where('status', 'Pending')->count(),
                    'In Progress' => $tasks->where('status', 'In Progress')->count(),
                    'Completed'   => $tasks->where('status', 'Completed')->count(),
                    'Skipped'     => $tasks->where('status', 'Skipped')->count(),
                    'total'       => $tasks->count(),
                ],
            ]);
        }

        return $this->ok([
            'date'  => $date,
            'tasks' => $tasks->map(fn ($t) => $this->presentTask($t)),
        ]);
    }

    public function show($taskId): JsonResponse
    {
        $task = EmployeeTask::with(['employee.department', 'assignedBy', 'creator'])->find($taskId);
        if (!$task)            return $this->fail('Task not found.', 404);
        if (!$this->canChatOnTask($task)) return $this->fail('Not allowed.', 403);

        return $this->ok(['task' => $this->presentTask($task, true)]);
    }

    public function store(Request $request): JsonResponse
    {
        if ($r = $this->requireEmployee()) return $r;

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'priority'       => 'nullable|in:Low,Medium,High',
            'status'         => 'nullable|in:Pending,In Progress,Completed,Skipped',
            'scheduled_date' => 'nullable|date',
            'due_date'       => 'nullable|date',
            'employee_id'    => 'nullable|integer|exists:employees,id',
        ]);

        $emp = $this->currentEmployee();
        $targetEmployeeId = $data['employee_id'] ?? $emp->id;

        // Non-admins can only create tasks for themselves.
        if ($targetEmployeeId !== $emp->id && !$this->isAdmin()) {
            return $this->fail('You can only add tasks to your own list.', 403);
        }

        $task = DB::transaction(function () use ($data, $targetEmployeeId) {
            $task = EmployeeTask::create([
                'employee_id'    => $targetEmployeeId,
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

        $task->load(['employee.department', 'assignedBy', 'creator']);

        return $this->ok(['task' => $this->presentTask($task, true)], 'Task created.', 201);
    }

    public function update(Request $request, $taskId): JsonResponse
    {
        $task = EmployeeTask::find($taskId);
        if (!$task) return $this->fail('Task not found.', 404);
        if (!$this->canActOnTask($task)) return $this->fail('Not allowed.', 403);

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'priority'       => 'nullable|in:Low,Medium,High',
            'scheduled_date' => 'nullable|date',
            'due_date'       => 'nullable|date',
        ]);

        $changed = [];
        foreach (['title', 'description', 'priority', 'scheduled_date', 'due_date'] as $f) {
            if (array_key_exists($f, $data) && (string) $task->{$f} !== (string) $data[$f]) {
                $changed[] = $f;
            }
        }

        DB::transaction(function () use ($task, $data, $changed) {
            $task->update($data);
            if (!empty($changed)) {
                EmployeeTaskHistory::create([
                    'task_id'    => $task->id,
                    'user_id'    => Auth::id(),
                    'action'     => 'updated',
                    'note'       => 'Updated: ' . implode(', ', $changed),
                    'created_at' => now(),
                ]);
            }
        });

        return $this->ok(['task' => $this->presentTask($task->fresh(['assignedBy', 'creator']), true)], 'Task updated.');
    }

    public function updateStatus(Request $request, $taskId): JsonResponse
    {
        $data = $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed,Skipped',
        ]);

        $task = EmployeeTask::find($taskId);
        if (!$task) return $this->fail('Task not found.', 404);
        if (!$this->canActOnTask($task)) return $this->fail('Not allowed.', 403);

        $from = $task->status;
        $to   = $data['status'];

        if ($from === $to) {
            return $this->ok(['task' => $this->presentTask($task->fresh())]);
        }

        DB::transaction(function () use ($task, $from, $to) {
            $task->status = $to;
            if ($to === 'Completed')      $task->completed_at = now();
            elseif ($from === 'Completed') $task->completed_at = null;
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

        return $this->ok(['task' => $this->presentTask($task->fresh())], 'Status updated.');
    }

    /* ============================================================
     |  History
     | ============================================================ */

    public function history($taskId): JsonResponse
    {
        $task = EmployeeTask::find($taskId);
        if (!$task) return $this->fail('Task not found.', 404);
        if (!$this->canChatOnTask($task)) return $this->fail('Not allowed.', 403);

        $items = $task->histories()->with('user')->get()->map(function ($h) {
            return [
                'id'           => $h->id,
                'action'       => $h->action,
                'from_status'  => $h->from_status,
                'to_status'    => $h->to_status,
                'note'         => $h->note,
                'user_id'      => $h->user_id,
                'user_name'    => $h->user
                    ? trim(($h->user->first_name ?? '') . ' ' . ($h->user->last_name ?? ''))
                    : 'System',
                'created_at'   => optional($h->created_at)->toIso8601String(),
                'created_diff' => optional($h->created_at)->diffForHumans(),
            ];
        });

        return $this->ok(['history' => $items]);
    }

    /* ============================================================
     |  Chat
     | ============================================================ */

    public function messages(Request $request, $taskId): JsonResponse
    {
        $task = EmployeeTask::find($taskId);
        if (!$task) return $this->fail('Task not found.', 404);
        if (!$this->canChatOnTask($task)) return $this->fail('Not allowed.', 403);

        $request->validate([
            'after_id' => 'nullable|integer|min:0',
            'limit'    => 'nullable|integer|min:1|max:200',
        ]);

        $q = $task->messages()->with('user')->orderBy('id');

        if ($request->filled('after_id')) {
            $q->where('id', '>', (int) $request->query('after_id'));
        }

        $limit = (int) $request->query('limit', 100);
        $items = $q->limit($limit)->get()->map(fn ($m) => $this->presentMessage($m));

        return $this->ok([
            'messages' => $items,
            'last_id'  => $items->last()['id'] ?? null,
        ]);
    }

    public function sendMessage(Request $request, $taskId): JsonResponse
    {
        $task = EmployeeTask::find($taskId);
        if (!$task) return $this->fail('Task not found.', 404);
        if (!$this->canChatOnTask($task)) return $this->fail('Not allowed.', 403);

        $data = $request->validate([
            'body'              => 'required|string',
            'mentions'          => 'nullable|array',
            'mentions.*.id'     => 'required_with:mentions|integer',
            'mentions.*.label'  => 'required_with:mentions|string',
        ]);

        $message = EmployeeTaskMessage::create([
            'task_id'    => $task->id,
            'user_id'    => Auth::id(),
            'body'       => $data['body'],
            'mentions'   => $data['mentions'] ?? null,
            'created_at' => now(),
        ]);

        // Sender always becomes a participant
        $this->addParticipant($task->id, Auth::id(), Auth::id());

        // Resolve @mentioned employees → their linked user_id and add as participants
        if (!empty($data['mentions'])) {
            $employeeIds = collect($data['mentions'])->pluck('id')->filter()->unique()->all();
            if (!empty($employeeIds)) {
                $userIds = Employee::whereIn('id', $employeeIds)
                    ->whereNotNull('user_id')
                    ->pluck('user_id');
                foreach ($userIds as $uid) {
                    $this->addParticipant($task->id, $uid, Auth::id());
                }
            }
        }

        $this->markReadCursor($task->id, Auth::id(), $message->id);
        $message->load('user');

        return $this->ok(['message' => $this->presentMessage($message)], 'Message sent.', 201);
    }

    public function markRead($taskId): JsonResponse
    {
        $task = EmployeeTask::find($taskId);
        if (!$task) return $this->fail('Task not found.', 404);
        if (!$this->canChatOnTask($task)) return $this->fail('Not allowed.', 403);

        $latestId = EmployeeTaskMessage::where('task_id', $task->id)->max('id');
        $this->markReadCursor($task->id, Auth::id(), $latestId);

        return $this->ok(['last_read_message_id' => $latestId], 'Marked read.');
    }

    /* ============================================================
     |  Inbox
     | ============================================================ */

    public function inbox(): JsonResponse
    {
        $userId  = Auth::id();
        $taskIds = EmployeeTaskParticipant::where('user_id', $userId)
            ->pluck('task_id')
            ->unique()
            ->values();

        if ($taskIds->isEmpty()) {
            return $this->ok(['inbox' => [], 'total_unread' => 0]);
        }

        $tasks = EmployeeTask::with(['employee.department'])
            ->whereIn('id', $taskIds)
            ->get();

        $latestPerTask = EmployeeTaskMessage::with('user')
            ->whereIn('task_id', $taskIds)
            ->orderByDesc('id')
            ->get()
            ->groupBy('task_id')
            ->map(fn ($coll) => $coll->first());

        $reads = EmployeeTaskRead::whereIn('task_id', $taskIds)
            ->where('user_id', $userId)
            ->get()
            ->keyBy('task_id');

        $unread = [];
        foreach ($tasks as $task) {
            $cursor = optional($reads->get($task->id))->last_read_message_id ?? 0;
            $unread[$task->id] = EmployeeTaskMessage::where('task_id', $task->id)
                ->where('id', '>', $cursor)
                ->where('user_id', '!=', $userId)
                ->count();
        }

        $rows = $tasks->map(function ($task) use ($latestPerTask, $unread) {
            $latest = $latestPerTask->get($task->id);
            return [
                'task'         => $this->presentTask($task, true),
                'latest'       => $latest ? $this->presentMessage($latest) : null,
                'unread_count' => $unread[$task->id] ?? 0,
            ];
        })->sortByDesc(function ($row) {
            $latestId = optional($row['latest'])['id'] ?? 0;
            return ($row['unread_count'] > 0 ? 1e15 : 0) + $latestId;
        })->values();

        return $this->ok([
            'inbox'        => $rows,
            'total_unread' => collect($unread)->sum(),
        ]);
    }

    /* ============================================================
     |  Mentionables (employees autocomplete for chat @ feature)
     | ============================================================ */

    public function mentionables(Request $request, MentionableService $service): JsonResponse
    {
        $q       = trim((string) $request->query('q', ''));
        $results = $service->search($q);

        return $this->ok(['data' => $results->values()]);
    }

    /* ============================================================
     |  Helpers
     | ============================================================ */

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

    private function presentEmployee(Employee $emp): array
    {
        return [
            'id'          => $emp->id,
            'employee_id' => $emp->employee_id,
            'first_name'  => $emp->first_name,
            'last_name'   => $emp->last_name,
            'full_name'   => trim($emp->first_name . ' ' . $emp->last_name),
            'mobile'      => $emp->mobile,
            'email'       => $emp->email,
            'designation' => $emp->designation,
            'department'  => $emp->department ? [
                'id'   => $emp->department->id,
                'name' => $emp->department->name,
            ] : null,
            'status'      => $emp->status,
        ];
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
            'completed_at'   => optional($task->completed_at)->toIso8601String(),
            'created_at'     => optional($task->created_at)->toIso8601String(),
        ];

        if ($detail) {
            $base['employee']    = $task->employee ? $this->presentEmployee($task->employee) : null;
            $base['assigned_by'] = $task->assignedBy ? [
                'id'   => $task->assignedBy->id,
                'name' => trim(($task->assignedBy->first_name ?? '') . ' ' . ($task->assignedBy->last_name ?? '')),
            ] : null;
            $base['created_by'] = $task->creator ? [
                'id'   => $task->creator->id,
                'name' => trim(($task->creator->first_name ?? '') . ' ' . ($task->creator->last_name ?? '')),
            ] : null;
        }

        return $base;
    }

    private function presentMessage(EmployeeTaskMessage $m): array
    {
        return [
            'id'           => $m->id,
            'task_id'      => $m->task_id,
            'user_id'      => $m->user_id,
            'user_name'    => $m->user ? trim(($m->user->first_name ?? '') . ' ' . ($m->user->last_name ?? '')) : 'Unknown',
            'body'         => $m->body,
            'mentions'     => $m->mentions ?? [],
            'is_me'        => $m->user_id === Auth::id(),
            'created_at'   => optional($m->created_at)->toIso8601String(),
            'created_diff' => optional($m->created_at)->diffForHumans(),
        ];
    }

    /* ============================================================
     |  Response sugar
     | ============================================================ */

    private function ok(array $payload = [], string $message = '', int $status = 200): JsonResponse
    {
        return response()->json(array_merge([
            'success' => true,
            'message' => $message,
        ], $payload), $status);
    }

    private function fail(string $message, int $status = 400, array $payload = []): JsonResponse
    {
        return response()->json(array_merge([
            'success' => false,
            'message' => $message,
        ], $payload), $status);
    }
}
