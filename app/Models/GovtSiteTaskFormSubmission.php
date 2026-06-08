<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtSiteTaskFormSubmission extends Model
{
    protected $table = 'govt_site_task_form_submissions';

    protected $fillable = [
        'govt_site_task_id',
        'data',
        'submitted_by',
        'submitted_at',
    ];

    protected $casts = [
        'data'         => 'array',
        'submitted_at' => 'datetime',
    ];

    public function task()
    {
        return $this->belongsTo(GovtSiteTask::class, 'govt_site_task_id');
    }

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
