<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEngagementTaskHistory extends Model
{
    protected $table = 'retail_engagement_task_histories';

    protected $fillable = [
        'retail_engagement_task_id',
        'actor_id',
        'field',
        'old_value',
        'new_value',
        'description',
    ];

    public function task()
    {
        return $this->belongsTo(RetailEngagementTask::class, 'retail_engagement_task_id');
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
