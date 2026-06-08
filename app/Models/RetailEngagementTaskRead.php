<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEngagementTaskRead extends Model
{
    protected $table = 'retail_engagement_task_reads';

    protected $fillable = [
        'retail_engagement_task_id',
        'user_id',
        'last_read_message_id',
        'last_read_at',
    ];

    protected $casts = [
        'last_read_at' => 'datetime',
    ];
}
