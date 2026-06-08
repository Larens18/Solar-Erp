<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;
use App\Models\RetailEngagementTask;
use App\Models\RetailEngagementTaskMessage;
use App\Models\RetailEngagementTaskParticipant;
use App\Models\RetailEngagementTaskRead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RetailEngagementInboxController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
        $this->middleware('permission:Retail-Inbox-Index', ['only' => ['index']]);
    }

    public function index()
    {
        $userId = Auth::id();

        // Tasks where I am a participant (mentioned or sender) — assumes
        // mentionables source = users (mentionable_id == user id).
        $taskIds = RetailEngagementTaskParticipant::where('mentionable_id', $userId)
            ->pluck('retail_engagement_task_id')
            ->unique()
            ->values();

        if ($taskIds->isEmpty()) {
            return view('retail.engagement.inbox', [
                'rows' => collect(),
                'totalUnread' => 0,
            ]);
        }

        $tasks = RetailEngagementTask::with([
            'taskMaster',
            'phase.phaseMaster',
            'phase.engagement.contact',
        ])->whereIn('id', $taskIds)->get();

        // Latest message per task
        $latestPerTask = RetailEngagementTaskMessage::with('sender')
            ->whereIn('retail_engagement_task_id', $taskIds)
            ->orderByDesc('id')
            ->get()
            ->groupBy('retail_engagement_task_id')
            ->map(fn ($coll) => $coll->first());

        // Reads (per task for current user)
        $reads = RetailEngagementTaskRead::whereIn('retail_engagement_task_id', $taskIds)
            ->where('user_id', $userId)
            ->get()
            ->keyBy('retail_engagement_task_id');

        // Unread counts: messages with id > last_read_message_id (or all if no read row)
        $unreadCounts = [];
        foreach ($tasks as $task) {
            $lastRead = $reads->get($task->id);
            $cursor = $lastRead?->last_read_message_id ?? 0;
            $unreadCounts[$task->id] = RetailEngagementTaskMessage::where('retail_engagement_task_id', $task->id)
                ->where('id', '>', $cursor)
                ->where('sender_id', '!=', $userId) // don't count my own as unread
                ->count();
        }

        $rows = $tasks->map(function ($task) use ($latestPerTask, $unreadCounts) {
            $latest = $latestPerTask->get($task->id);
            return [
                'task'         => $task,
                'engagement'   => optional($task->phase)->engagement,
                'phase_name'   => optional(optional($task->phase)->phaseMaster)->name,
                'task_name'    => optional($task->taskMaster)->name,
                'latest'       => $latest,
                'unread_count' => $unreadCounts[$task->id] ?? 0,
            ];
        })->sortByDesc(function ($row) {
            $latestId = optional($row['latest'])->id ?? 0;
            return ($row['unread_count'] > 0 ? 1e15 : 0) + $latestId;
        })->values();

        return view('retail.engagement.inbox', [
            'rows'        => $rows,
            'totalUnread' => collect($unreadCounts)->sum(),
        ]);
    }

    /**
     * Lightweight count for sidebar badge.
     */
    public static function unreadBadgeCount(): int
    {
        $userId = Auth::id();
        if (!$userId) return 0;

        $taskIds = RetailEngagementTaskParticipant::where('mentionable_id', $userId)
            ->pluck('retail_engagement_task_id');
        if ($taskIds->isEmpty()) return 0;

        $reads = RetailEngagementTaskRead::whereIn('retail_engagement_task_id', $taskIds)
            ->where('user_id', $userId)
            ->pluck('last_read_message_id', 'retail_engagement_task_id');

        $count = 0;
        foreach ($taskIds as $tid) {
            $cursor = $reads->get($tid) ?? 0;
            $count += RetailEngagementTaskMessage::where('retail_engagement_task_id', $tid)
                ->where('id', '>', $cursor)
                ->where('sender_id', '!=', $userId)
                ->count();
        }
        return $count;
    }
}
