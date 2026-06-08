<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAttendanceLog extends Model
{
    protected $fillable = [
        'attendance_id',
        'employee_id',
        'employee_name',
        'employee_mobile',
        'punch_date',
        'punch_time',
        'attendance_type',
        'status',
        'latitude',
        'longitude',
        'location',
        'remarks',
        'attendance_from',
        'created_by',
    ];

    protected $casts = [
        'punch_date'       => 'date',
        'latitude'         => 'decimal:7',
        'longitude'        => 'decimal:7',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function generateAttendanceId(): string
    {
        $last = static::orderByDesc('id')->first();

        if ($last && preg_match('/ATT(\d+)/', $last->attendance_id, $m)) {
            $next = (int) $m[1] + 1;
        } else {
            $next = 1;
        }

        return 'ATT' . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }
}
