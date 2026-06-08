<?php

namespace App\Models;

use App\Traits\HasRetailAssignments;
use Illuminate\Database\Eloquent\Model;

class GovtSite extends Model
{
    use HasRetailAssignments;

    protected $table = 'govt_sites';

    protected $fillable = [
        'govt_project_id',
        'district_id',
        'name',
        'site_code',
        'block',
        'village',
        'habitation',
        'address',
        'contact_person',
        'contact_phone',
        'status',
        'assigned_employee_id',
        'assigned_contractor_id',
        'started_at',
        'ended_at',
        'notes',
        'form_data',
        'created_by',
    ];

    protected $casts = [
        'started_at' => 'date',
        'ended_at'   => 'date',
        'form_data'  => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(GovtProject::class, 'govt_project_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function phases()
    {
        return $this->hasMany(GovtSitePhase::class, 'govt_site_id')->orderBy('sort_order');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dispatches()
    {
        return $this->hasMany(GovtDispatch::class, 'govt_site_id')->orderBy('dispatch_no');
    }

    /** The site task flagged as the BOM task (one per site). */
    public function bomTask(): ?GovtSiteTask
    {
        return GovtSiteTask::query()
            ->whereHas('phase', fn ($q) => $q->where('govt_site_id', $this->id))
            ->where('is_bom', true)
            ->first();
    }

    /** The site task flagged as the Dispatch task (one per site). */
    public function dispatchTask(): ?GovtSiteTask
    {
        return GovtSiteTask::query()
            ->whereHas('phase', fn ($q) => $q->where('govt_site_id', $this->id))
            ->where('is_dispatch', true)
            ->with('taskMaster')
            ->first();
    }

    /** This site's BOM selection (captured on its BOM task), with items. */
    public function bomSelection(): ?GovtBomSelection
    {
        $bomTask = $this->bomTask();
        if (!$bomTask) {
            return null;
        }

        return GovtBomSelection::with('items')
            ->where('govt_site_task_id', $bomTask->id)
            ->first();
    }
}
