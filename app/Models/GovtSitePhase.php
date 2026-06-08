<?php

namespace App\Models;

use App\Traits\HasRetailAssignments;
use Illuminate\Database\Eloquent\Model;

class GovtSitePhase extends Model
{
    use HasRetailAssignments;

    protected $table = 'govt_site_phases';

    protected $fillable = [
        'govt_site_id',
        'govt_phase_master_id',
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
        'started_at' => 'date',
        'ended_at'   => 'date',
    ];

    public function site()
    {
        return $this->belongsTo(GovtSite::class, 'govt_site_id');
    }

    public function phaseMaster()
    {
        return $this->belongsTo(GovtPhaseMaster::class, 'govt_phase_master_id');
    }

    public function tasks()
    {
        return $this->hasMany(GovtSiteTask::class, 'govt_site_phase_id')->orderBy('sort_order');
    }
}
