<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtPhaseMaster extends Model
{
    protected $table = 'govt_phase_masters';

    public const DEFAULT_STATUSES = ['Pending', 'In Progress', 'Completed', 'On Hold'];

    protected $fillable = [
        'name',
        'status',
        'statuses',
        'sort_order',
        'created_by',
    ];

    protected $casts = [
        'statuses' => 'array',
    ];

    /** The status options to use for phases of this type (custom or default). */
    public function effectiveStatuses(): array
    {
        $custom = array_values(array_filter(array_map('trim', (array) ($this->statuses ?? []))));
        return $custom ?: self::DEFAULT_STATUSES;
    }

    public function tasks()
    {
        return $this->hasMany(GovtTaskMaster::class, 'govt_phase_master_id')->orderBy('sort_order');
    }

    public function activeTasks()
    {
        return $this->tasks()->where('status', 'Active');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function templatePhases()
    {
        return $this->hasMany(GovtTemplatePhase::class, 'govt_phase_master_id');
    }
}
