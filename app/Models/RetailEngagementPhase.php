<?php

namespace App\Models;

use App\Traits\HasRetailAssignments;
use Illuminate\Database\Eloquent\Model;

class RetailEngagementPhase extends Model
{
    use HasRetailAssignments;

    protected $table = 'retail_engagement_phases';

    protected $fillable = [
        'retail_engagement_id',
        'retail_phase_master_id',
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

    public function engagement()
    {
        return $this->belongsTo(RetailEngagement::class, 'retail_engagement_id');
    }

    public function phaseMaster()
    {
        return $this->belongsTo(RetailPhaseMaster::class, 'retail_phase_master_id');
    }

    public function tasks()
    {
        return $this->hasMany(RetailEngagementTask::class, 'retail_engagement_phase_id')
            ->orderBy('sort_order');
    }
}
