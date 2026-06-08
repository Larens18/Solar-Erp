<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageDelivered implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public $conversationId;
    public $messageId;
    public $deliveredAt;

    public function __construct($conversationId, $messageId, $deliveredAt)
    {
        $this->conversationId = $conversationId;
        $this->messageId = $messageId;
        $this->deliveredAt = $deliveredAt;
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel("conversation.{$this->conversationId}")];
    }

    public function broadcastAs(): string
    {
        return 'message.delivered';
    }
}
