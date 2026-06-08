<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTaskParticipant extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'added_by',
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
