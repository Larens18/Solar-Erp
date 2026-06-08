<?php

namespace App\Http\Controllers;

use App\Models\EmployeeTask;
use App\Models\EmployeeTaskMessage;
use App\Models\EmployeeTaskParticipant;
use App\Models\EmployeeTaskRead;
use Illuminate\Support\Facades\Auth;

class EmployeeTaskInboxController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $taskIds = EmployeeTaskParticipant::where('user_id', $userId)
            ->pluck('task_id')
            ->unique()
            ->values();

        if ($taskIds->isEmpty()) {
            return view('employee.tasks.inbox', [
                'rows'        => collect(),
                'totalUnread' => 0,
            ]);
        }

        $tasks = EmployeeTask::with(['employee.department', 'assignedBy'])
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

        $unreadCounts = [];
        foreach ($tasks as $task) {
            $cursor = optional($reads->get($task->id))->last_read_message_id ?? 0;
            $unreadCounts[$task->id] = EmployeeTaskMessage::where('task_id', $task->id)
                ->where('id', '>', $cursor)
                ->where('user_id', '!=', $userId)
                ->count();
        }

        $rows = $tasks->map(function ($task) use ($latestPerTask, $unreadCounts) {
            $latest = $latestPerTask->get($task->id);
            return [
                'task'         => $task,
                'employee'     => $task->employee,
                'latest'       => $latest,
                'unread_count' => $unreadCounts[$task->id] ?? 0,
            ];
        })->sortByDesc(function ($row) {
            $latestId = optional($row['latest'])->id ?? 0;
            return ($row['unread_count'] > 0 ? 1e15 : 0) + $latestId;
        })->values();

        return view('employee.tasks.inbox', [
            'rows'        => $rows,
            'totalUnread' => collect($unreadCounts)->sum(),
        ]);
    }

    public static function unreadBadgeCount(): int
    {
        $userId = Auth::id();
        if (!$userId) return 0;

        $taskIds = EmployeeTaskParticipant::where('user_id', $userId)->pluck('task_id');
        if ($taskIds->isEmpty()) return 0;

        $reads = EmployeeTaskRead::whereIn('task_id', $taskIds)
            ->where('user_id', $userId)
            ->pluck('last_read_message_id', 'task_id');

        $count = 0;
        foreach ($taskIds as $tid) {
            $cursor = $reads->get($tid) ?? 0;
            $count += EmployeeTaskMessage::where('task_id', $tid)
                ->where('id', '>', $cursor)
                ->where('user_id', '!=', $userId)
                ->count();
        }
        return $count;
    }
}
