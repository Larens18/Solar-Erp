<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEngagementTaskFormSubmission extends Model
{
    protected $table = 'retail_engagement_task_form_submissions';

    protected $fillable = [
        'retail_engagement_task_id',
        'submitted_by',
        'data',
        'submitted_at',
    ];

    protected $casts = [
        'data'         => 'array',
        'submitted_at' => 'datetime',
    ];

    public function task()
    {
        return $this->belongsTo(RetailEngagementTask::class, 'retail_engagement_task_id');
    }

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
