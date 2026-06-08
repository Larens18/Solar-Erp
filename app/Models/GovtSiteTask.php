<?php

namespace App\Models;

use App\Traits\HasRetailAssignments;
use Illuminate\Database\Eloquent\Model;

class GovtSiteTask extends Model
{
    use HasRetailAssignments;

    protected $table = 'govt_site_tasks';

    protected $fillable = [
        'govt_site_phase_id',
        'govt_task_master_id',
        'is_bom',
        'is_dispatch',
        'sort_order',
        'status',
        'custom_status',
        'assigned_employee_id',
        'assigned_contractor_id',
        'started_at',
        'ended_at',
        'remarks',
        'running_remarks',
    ];

    protected $casts = [
        'is_bom'      => 'boolean',
        'is_dispatch' => 'boolean',
        'started_at'  => 'date',
        'ended_at'    => 'date',
    ];

    public function phase()
    {
        return $this->belongsTo(GovtSitePhase::class, 'govt_site_phase_id');
    }

    public function taskMaster()
    {
        return $this->belongsTo(GovtTaskMaster::class, 'govt_task_master_id');
    }

    public function submission()
    {
        return $this->hasOne(GovtSiteTaskFormSubmission::class, 'govt_site_task_id');
    }

    public function bomSelection()
    {
        return $this->hasOne(GovtBomSelection::class, 'govt_site_task_id');
    }

    public function dispatches()
    {
        return $this->hasMany(GovtDispatch::class, 'govt_site_task_id')->orderBy('dispatch_no');
    }

    public function attachments()
    {
        return $this->hasMany(GovtTaskAttachment::class, 'govt_site_task_id')->latest('id');
    }
}
