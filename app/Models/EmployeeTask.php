<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeTask extends Model
{
    use SoftDeletes;

    public const STATUSES = ['Pending', 'In Progress', 'Completed', 'Skipped'];

    protected $fillable = [
        'employee_id',
        'retail_engagement_task_id',
        'govt_site_task_id',
        'title',
        'description',
        'priority',
        'status',
        'scheduled_date',
        'due_date',
        'completed_at',
        'assigned_by',
        'created_by',
        'deleted_by',
        'deletion_remark',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'due_date'       => 'date',
        'completed_at'   => 'datetime',
        'deleted_at'     => 'datetime',
    ];

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function retailTask()
    {
        return $this->belongsTo(RetailEngagementTask::class, 'retail_engagement_task_id');
    }

    public function govtTask()
    {
        return $this->belongsTo(GovtSiteTask::class, 'govt_site_task_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function histories()
    {
        return $this->hasMany(EmployeeTaskHistory::class, 'task_id')->orderBy('created_at');
    }

    public function messages()
    {
        return $this->hasMany(EmployeeTaskMessage::class, 'task_id')->orderBy('created_at');
    }
}
