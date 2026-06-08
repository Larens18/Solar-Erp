<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'employee_id',
        'first_name',
        'last_name',
        'mobile',
        'email',
        'gender',
        'dob',
        'address',
        'remark',
        'department_id',
        'designation',
        'user_id',
        'status',
        'task_enabled',
        'created_by',
    ];

    protected $casts = [
        'dob'          => 'date',
        'task_enabled' => 'boolean',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        // Inactivating an employee soft-deletes its user (to block login), but
        // the employee still owns that account — and its role lives on the user.
        // Include trashed users so the role/account stays visible and manageable
        // while inactive, and can be restored on reactivation.
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tasks()
    {
        return $this->hasMany(EmployeeTask::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public static function generateEmployeeId(): string
    {
        $last = static::orderByDesc('id')->first();

        if ($last && preg_match('/EMP(\d+)/', $last->employee_id, $m)) {
            $next = (int) $m[1] + 1;
        } else {
            $next = 1;
        }

        return 'EMP' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
