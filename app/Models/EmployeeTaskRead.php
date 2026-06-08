<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTaskRead extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'last_read_message_id',
        'last_read_at',
    ];

    protected $casts = [
        'last_read_at' => 'datetime',
    ];

    public function task()
    {
        return $this->belongsTo(EmployeeTask::class, 'task_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
