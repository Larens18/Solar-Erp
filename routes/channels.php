<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Conversation;
use App\Models\ConversationParticipant;

Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
Broadcast::channel('conversation.{id}', function ($user, $id) {
    return ConversationParticipant::where('user_id', $user->id)
        ->where('conversation_id', $id)
        ->exists();
});

// Dedicated channel for complaint group chats — authorised if user is a participant
Broadcast::channel('complaint.{complaintId}', function ($user, $complaintId) {
    $conversation = Conversation::where('complaint_id', $complaintId)->first();
    if (!$conversation) return false;
    return ConversationParticipant::where('user_id', $user->id)
        ->where('conversation_id', $conversation->id)
        ->exists();
});
