<?php

namespace App\Models;

use App\Traits\HasRetailAssignments;
use Illuminate\Database\Eloquent\Model;

class RetailEngagementTask extends Model
{
    use HasRetailAssignments;

    protected $table = 'retail_engagement_tasks';

    protected $fillable = [
        'retail_engagement_phase_id',
        'retail_task_master_id',
        'is_dispatch',
        'is_bom',
        'sort_order',
        'status',
        'assigned_employee_id',
        'assigned_contractor_id',
        'started_at',
        'ended_at',
        'remarks',
        'running_remarks',
    ];

    protected $casts = [
        'is_dispatch' => 'boolean',
        'is_bom'      => 'boolean',
        'started_at'  => 'date',
        'ended_at'    => 'date',
    ];

    public function phase()
    {
        return $this->belongsTo(RetailEngagementPhase::class, 'retail_engagement_phase_id');
    }

    public function taskMaster()
    {
        return $this->belongsTo(RetailTaskMaster::class, 'retail_task_master_id');
    }

    public function histories()
    {
        return $this->hasMany(RetailEngagementTaskHistory::class, 'retail_engagement_task_id')
            ->latest();
    }

    public function messages()
    {
        return $this->hasMany(RetailEngagementTaskMessage::class, 'retail_engagement_task_id')
            ->oldest();
    }

    public function participants()
    {
        return $this->hasMany(RetailEngagementTaskParticipant::class, 'retail_engagement_task_id');
    }

    public function submission()
    {
        return $this->hasOne(RetailEngagementTaskFormSubmission::class, 'retail_engagement_task_id');
    }

    public function bomSelection()
    {
        return $this->hasOne(BomSelection::class, 'retail_engagement_task_id');
    }

    public function dispatches()
    {
        return $this->hasMany(RetailDispatch::class, 'retail_engagement_task_id')
            ->orderBy('dispatch_no');
    }

    /**
     * The engagement this task belongs to (task → phase → engagement).
     */
    public function engagement()
    {
        return optional($this->phase)->engagement;
    }
}
