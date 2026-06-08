<?php

namespace App\Traits;

use App\Models\Contractor;
use App\Models\Employee;
use App\Models\RetailAssignmentLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Shared Employee / Contractor assignment behaviour for the retail work
 * levels (engagement / phase / task). The model must have nullable
 * `assigned_employee_id` and `assigned_contractor_id` columns.
 */
trait HasRetailAssignments
{
    public function assignedEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assigned_employee_id');
    }

    public function assignedContractor(): BelongsTo
    {
        return $this->belongsTo(Contractor::class, 'assigned_contractor_id');
    }

    public function assignmentLogs(): MorphMany
    {
        return $this->morphMany(RetailAssignmentLog::class, 'assignable')
            ->latest('assigned_at')
            ->latest('id');
    }
}
