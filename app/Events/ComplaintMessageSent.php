<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ComplaintMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public $message;
    public int $complaintId;

    public function __construct(Message $message)
    {
        $message->load(['sender', 'conversation.participants']);

        $this->complaintId = $message->conversation->complaint_id;

        // Attach sender name so the JS listener can render it inline
        $message->sender_name = $message->sender
            ? $message->sender->first_name . ' ' . $message->sender->last_name
            : '';

        $this->message = $message;
    }

    public function broadcastOn(): array
    {
        $channels = [
            new PrivateChannel("complaint.{$this->complaintId}"),
        ];

        // Sidebar unread-count channels for all other participants
        foreach ($this->message->conversation->participants as $participant) {
            if ($participant->user_id !== $this->message->user_id) {
                $channels[] = new PrivateChannel("user.{$participant->user_id}");
            }
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'complaint.message.sent';
    }
}
