<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtTaskMasterForm extends Model
{
    protected $table = 'govt_task_master_forms';

    protected $fillable = [
        'govt_task_master_id',
        'schema',
    ];

    protected $casts = [
        'schema' => 'array',
    ];

    public function taskMaster()
    {
        return $this->belongsTo(GovtTaskMaster::class, 'govt_task_master_id');
    }

    public function hasFields(): bool
    {
        return is_array($this->schema) && count($this->schema) > 0;
    }
}
