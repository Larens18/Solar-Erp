<?php

namespace App\Models;

use App\Traits\HasRetailAssignments;
use Illuminate\Database\Eloquent\Model;

class RetailEngagement extends Model
{
    use HasRetailAssignments;

    protected $table = 'retail_engagements';

    protected $fillable = [
        'retail_contact_id',
        'retail_project_id',
        'name',
        'description',
        'estimated_start_date',
        'estimated_end_date',
        'actual_start_date',
        'actual_end_date',
        'status',
        'assigned_employee_id',
        'assigned_contractor_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'estimated_start_date' => 'date',
        'estimated_end_date'   => 'date',
        'actual_start_date'    => 'date',
        'actual_end_date'      => 'date',
    ];

    public function contact()
    {
        return $this->belongsTo(RetailContact::class, 'retail_contact_id');
    }

    public function template()
    {
        return $this->belongsTo(RetailProject::class, 'retail_project_id');
    }

    public function phases()
    {
        return $this->hasMany(RetailEngagementPhase::class, 'retail_engagement_id')
            ->orderBy('sort_order');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dispatches()
    {
        return $this->hasMany(RetailDispatch::class, 'retail_engagement_id')
            ->orderBy('dispatch_no');
    }

    /**
     * The engagement task flagged as the dispatch task (there is exactly
     * one, copied from the project template). Null only for legacy
     * engagements created before this feature.
     */
    public function dispatchTask(): ?RetailEngagementTask
    {
        return RetailEngagementTask::query()
            ->whereHas('phase', fn ($q) => $q->where('retail_engagement_id', $this->id))
            ->where('is_dispatch', true)
            ->with('taskMaster')
            ->first();
    }

    /**
     * The BOM selected for this project. The BOM is captured on whichever
     * task carries a "bom" form field; there is one per engagement in
     * practice. Returns the BomSelection (with expanded items) or null.
     */
    public function projectBomSelection(): ?BomSelection
    {
        $tasks = RetailEngagementTask::query()
            ->whereHas('phase', fn ($q) => $q->where('retail_engagement_id', $this->id))
            ->get(['id', 'is_bom']);

        if ($tasks->isEmpty()) {
            return null;
        }

        // Prefer the dedicated BOM task; fall back to any task that happens
        // to carry a BOM selection (legacy projects without a BOM task).
        $bomTaskId = $tasks->firstWhere('is_bom', true)?->id;
        if ($bomTaskId) {
            $sel = BomSelection::with('items')
                ->where('retail_engagement_task_id', $bomTaskId)
                ->first();
            if ($sel) {
                return $sel;
            }
        }

        return BomSelection::with('items')
            ->whereIn('retail_engagement_task_id', $tasks->pluck('id'))
            ->whereHas('items')
            ->latest('id')
            ->first();
    }

    /**
     * The engagement task flagged as the BOM creation task (one per
     * project, copied from the template).
     */
    public function bomTask(): ?RetailEngagementTask
    {
        return RetailEngagementTask::query()
            ->whereHas('phase', fn ($q) => $q->where('retail_engagement_id', $this->id))
            ->where('is_bom', true)
            ->with('taskMaster')
            ->first();
    }
}
