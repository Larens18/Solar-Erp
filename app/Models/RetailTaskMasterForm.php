<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailTaskMasterForm extends Model
{
    protected $table = 'retail_task_master_forms';

    protected $fillable = [
        'retail_task_master_id',
        'schema',
    ];

    protected $casts = [
        'schema' => 'array',
    ];

    public function taskMaster()
    {
        return $this->belongsTo(RetailTaskMaster::class, 'retail_task_master_id');
    }

    public function hasFields(): bool
    {
        return is_array($this->schema) && count($this->schema) > 0;
    }
}
