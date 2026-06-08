<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskMasterDetail extends Model
{
    protected $fillable = [
        'task_master_id',
        'task_name',
        'description',
    ];

    public function master()
    {
        return $this->belongsTo(TaskMaster::class, 'task_master_id');
    }
}
