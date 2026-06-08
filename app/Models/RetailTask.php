<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailTask extends Model
{
    protected $table = 'retail_tasks';

    protected $fillable = [
        'retail_phase_id',
        'retail_task_master_id',
        'is_dispatch',
        'is_bom',
        'sort_order',
    ];

    protected $casts = [
        'is_dispatch' => 'boolean',
        'is_bom'      => 'boolean',
    ];

    public function phase()
    {
        return $this->belongsTo(RetailPhase::class, 'retail_phase_id');
    }

    public function taskMaster()
    {
        return $this->belongsTo(RetailTaskMaster::class, 'retail_task_master_id');
    }
}
