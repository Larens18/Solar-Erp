<?php

namespace App\Http\Controllers\Retail;

use App\Events\RetailTaskMessageSent;
use App\Http\Controllers\Controller;
use App\Models\RetailEngagementTask;
use App\Models\RetailEngagementTaskMessage;
use App\Models\RetailEngagementTaskParticipant;
use App\Models\Employee;
use App\Models\RetailEngagementTaskRead;
use App\Models\User;
use App\Services\MentionableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RetailEngagementTaskChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
    }

    public function history(int $taskId, MentionableService $mentions): JsonResponse
    {
        $task = RetailEngagementTask::with('histories')->findOrFail($taskId);

        $actorIds = $task->histories->pluck('actor_id')->filter()->unique()->values();
        $actors = User::whereIn('id', $actorIds)->get(['id', 'first_name', 'last_name', 'email'])
            ->keyBy('id');

        $items = $task->histories->map(function ($h) use ($actors) {
            $actor = $h->actor_id ? $actors->get($h->actor_id) : null;
            return [
                'id'          => $h->id,
                'description' => $h->description,
                'field'       => $h->field,
                'old_value'   => $h->old_value,
                'new_value'   => $h->new_value,
                'actor'       => $actor ? [
                    'id'    => $actor->id,
                    'name'  => trim($actor->first_name . ' ' . $actor->last_name) ?: $actor->email,
                    'email' => $actor->email,
                ] : null,
                'created_at'  => $h->created_at?->toIso8601String(),
                'created_for_humans' => $h->created_at?->diffForHumans(),
            ];
        })->values();

        return response()->json(['ok' => true, 'data' => $items]);
    }

    public function messages(int $taskId, MentionableService $mentions): JsonResponse
    {
        $task = RetailEngagementTask::with('messages.sender')->findOrFail($taskId);

        $items = $task->messages->map(fn ($m) => $this->presentMessage($m))->values();

        $this->markRead($task->id, $task->messages->max('id'));

        return response()->json(['ok' => true, 'data' => $items]);
    }

    public function send(Request $request, int $taskId, MentionableService $mentions): JsonResponse
    {
        $task = RetailEngagementTask::findOrFail($taskId);

        $validated = $request->validate([
            'body'       => 'required|string|max:5000',
            'mentions'   => 'nullable|array',
            'mentions.*' => 'integer',
        ]);

        // Only active, task-enabled employees can be mentioned / added to the
        // chat — drop anyone who has since been deactivated.
        $mentionIds = collect($validated['mentions'] ?? [])->map(fn ($x) => (int) $x)->unique()->values()->all();
        if (!empty($mentionIds)) {
            $mentionIds = Employee::whereIn('id', $mentionIds)
                ->where('status', 'Active')->where('task_enabled', true)
                ->pluck('id')->all();
        }

        $message = DB::transaction(function () use ($task, $validated, $mentionIds) {
            $message = RetailEngagementTaskMessage::create([
                'retail_engagement_task_id' => $task->id,
                'sender_id'                 => Auth::id(),
                'body'                      => $validated['body'],
                'mentions'                  => $mentionIds,
            ]);

            // Sender automatically becomes a participant of this task
            RetailEngagementTaskParticipant::firstOrCreate(
                [
                    'retail_engagement_task_id' => $task->id,
                    'mentionable_id'            => Auth::id(),
                ],
                ['added_by' => Auth::id()]
            );

            foreach ($mentionIds as $mid) {
                RetailEngagementTaskParticipant::firstOrCreate(
                    [
                        'retail_engagement_task_id' => $task->id,
                        'mentionable_id'            => $mid,
                    ],
                    ['added_by' => Auth::id()]
                );
            }

            return $message;
        });

        // Sender is "read up to" their own message
        $this->markRead($task->id, $message->id);

        $message->load('sender');

        broadcast(new RetailTaskMessageSent($message))->toOthers();

        return response()->json([
            'ok'   => true,
            'data' => $this->presentMessage($message),
        ]);
    }

    private function markRead(int $taskId, $messageId): void
    {
        if (!Auth::check()) return;
        if (!$messageId) {
            // Still touch the row so we know the user opened it
            RetailEngagementTaskRead::updateOrCreate(
                ['retail_engagement_task_id' => $taskId, 'user_id' => Auth::id()],
                ['last_read_at' => now()]
            );
            return;
        }
        RetailEngagementTaskRead::updateOrCreate(
            ['retail_engagement_task_id' => $taskId, 'user_id' => Auth::id()],
            ['last_read_message_id' => $messageId, 'last_read_at' => now()]
        );
    }

    private function presentMessage(RetailEngagementTaskMessage $m): array
    {
        return [
            'id'         => $m->id,
            'body'       => $m->body,
            'mentions'   => $m->mentions ?? [],
            'sender'     => $m->sender ? [
                'id'         => $m->sender->id,
                'name'       => trim($m->sender->first_name . ' ' . $m->sender->last_name) ?: $m->sender->email,
                'email'      => $m->sender->email,
                'avatar_url' => $m->sender->avatar_url,
                'is_me'      => $m->sender->id === Auth::id(),
            ] : null,
            'created_at' => $m->created_at?->toIso8601String(),
            'created_for_humans' => $m->created_at?->diffForHumans(),
        ];
    }
}
