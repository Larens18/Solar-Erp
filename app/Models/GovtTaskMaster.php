<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GovtTaskMaster extends Model
{
    protected $table = 'govt_task_masters';

    public const DEFAULT_STATUSES = ['Pending', 'In Progress', 'Completed', 'Skipped'];

    /** The fixed lifecycle every task carries, regardless of custom statuses. */
    public const STATIC_STATUSES = ['Pending', 'In Progress', 'Completed', 'On Hold', 'Skipped'];

    protected $fillable = [
        'govt_phase_master_id',
        'name',
        'status',
        'statuses',
        'sort_order',
        'created_by',
    ];

    protected $casts = [
        'statuses' => 'array',
    ];

    /** The status options to use for tasks of this type (custom or default). */
    public function effectiveStatuses(): array
    {
        $custom = array_values(array_filter(array_map('trim', (array) ($this->statuses ?? []))));
        return $custom ?: self::DEFAULT_STATUSES;
    }

    /** The custom statuses defined on this task master (empty if none). */
    public function customStatuses(): array
    {
        return array_values(array_filter(array_map('trim', (array) ($this->statuses ?? [])), fn ($s) => $s !== ''));
    }

    public function hasCustomStatuses(): bool
    {
        return count($this->customStatuses()) > 0;
    }

    public function phaseMaster()
    {
        return $this->belongsTo(GovtPhaseMaster::class, 'govt_phase_master_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function form()
    {
        return $this->hasOne(GovtTaskMasterForm::class, 'govt_task_master_id');
    }

    /**
     * The form schema is locked once any site has been created from a
     * template that uses this task (editing it would corrupt collected data).
     */
    public function isFormLocked(): bool
    {
        if (!$this->id) {
            return false;
        }

        return DB::table('govt_site_tasks')
            ->where('govt_task_master_id', $this->id)
            ->exists();
    }
}
