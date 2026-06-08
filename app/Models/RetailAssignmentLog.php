<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * One entry in the assignment timeline of a retail work level (project /
 * phase / task). A row represents a single assignment period for one kind
 * (employee or contractor): it opens at assigned_at and closes at
 * released_at (null while it is the current assignment).
 */
class RetailAssignmentLog extends Model
{
    protected $table = 'retail_assignment_logs';

    public const KIND_EMPLOYEE   = 'employee';
    public const KIND_CONTRACTOR = 'contractor';

    protected $fillable = [
        'assignable_type',
        'assignable_id',
        'assignee_kind',
        'assignee_id',
        'previous_assignee_id',
        'action',
        'assigned_by',
        'assigned_at',
        'released_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function assignable(): MorphTo
    {
        return $this->morphTo();
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /** Resolve the assignee (Employee or Contractor) named by this row. */
    public function assignee(): ?Model
    {
        if (!$this->assignee_id) {
            return null;
        }

        return $this->assignee_kind === self::KIND_CONTRACTOR
            ? Contractor::withTrashed()->find($this->assignee_id)
            : Employee::find($this->assignee_id);
    }
}
