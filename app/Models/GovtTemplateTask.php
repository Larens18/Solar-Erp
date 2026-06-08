<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtTemplateTask extends Model
{
    protected $table = 'govt_template_tasks';

    protected $fillable = [
        'govt_template_phase_id',
        'govt_task_master_id',
        'is_bom',
        'is_dispatch',
        'sort_order',
    ];

    protected $casts = [
        'is_bom'      => 'boolean',
        'is_dispatch' => 'boolean',
    ];

    public function templatePhase()
    {
        return $this->belongsTo(GovtTemplatePhase::class, 'govt_template_phase_id');
    }

    public function taskMaster()
    {
        return $this->belongsTo(GovtTaskMaster::class, 'govt_task_master_id');
    }
}
