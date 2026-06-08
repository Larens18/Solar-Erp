<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEngagementTaskMessage extends Model
{
    protected $table = 'retail_engagement_task_messages';

    protected $fillable = [
        'retail_engagement_task_id',
        'sender_id',
        'body',
        'mentions',
    ];

    protected $casts = [
        'mentions' => 'array',
    ];

    public function task()
    {
        return $this->belongsTo(RetailEngagementTask::class, 'retail_engagement_task_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
