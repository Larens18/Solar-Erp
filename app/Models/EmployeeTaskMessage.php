<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTaskMessage extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'task_id',
        'user_id',
        'body',
        'mentions',
        'created_at',
    ];

    protected $casts = [
        'mentions'   => 'array',
        'created_at' => 'datetime',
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
