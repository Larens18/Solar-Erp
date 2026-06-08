<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEngagementTaskParticipant extends Model
{
    protected $table = 'retail_engagement_task_participants';

    protected $fillable = [
        'retail_engagement_task_id',
        'mentionable_id',
        'added_by',
    ];

    public function task()
    {
        return $this->belongsTo(RetailEngagementTask::class, 'retail_engagement_task_id');
    }
}
