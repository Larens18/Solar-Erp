<?php

namespace App\Events;

use App\Models\RetailEngagementTaskMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RetailTaskMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public RetailEngagementTaskMessage $message;
    public array $payload;

    public function __construct(RetailEngagementTaskMessage $message)
    {
        $this->message = $message->load('sender');

        $this->payload = [
            'id'         => $message->id,
            'task_id'    => $message->retail_engagement_task_id,
            'body'       => $message->body,
            'mentions'   => $message->mentions ?? [],
            'sender'     => [
                'id'         => optional($message->sender)->id,
                'name'       => optional($message->sender)->first_name . ' ' . optional($message->sender)->last_name,
                'email'      => optional($message->sender)->email,
                'avatar_url' => optional($message->sender)->avatar_url,
            ],
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('retail-task.' . $this->message->retail_engagement_task_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'task.message.sent';
    }

    public function broadcastWith(): array
    {
        return $this->payload;
    }
}
