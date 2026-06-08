<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public $message;
    public $html;

    public function __construct(Message $message)
    {
        $this->message = $message->load(['sender', 'conversation.participants']);

        // Attach sender_name so complaint group chat JS can show it inline
        $this->message->sender_name = $this->message->sender
            ? $this->message->sender->first_name . ' ' . $this->message->sender->last_name
            : '';

        $this->html = view('chat.partials.message', [
            'msg' => $this->message
        ])->render();
    }

    public function broadcastOn(): array
    {
        $channels = [];

        // Conversation channel (open chat)
        $channels[] = new PrivateChannel(
            'conversation.' . $this->message->conversation_id
        );

        // Sidebar unread channels
        foreach ($this->message->conversation->participants as $participant) {
            if ($participant->user_id !== $this->message->user_id) {
                $channels[] = new PrivateChannel('user.' . $participant->user_id);
            }
        }

        return $channels;
    }

    public function broadcastAs()
    {
        return 'message.sent';
    }
}
