<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtTemplatePhase extends Model
{
    protected $table = 'govt_template_phases';

    protected $fillable = [
        'govt_project_template_id',
        'govt_phase_master_id',
        'sort_order',
    ];

    public function template()
    {
        return $this->belongsTo(GovtProjectTemplate::class, 'govt_project_template_id');
    }

    public function phaseMaster()
    {
        return $this->belongsTo(GovtPhaseMaster::class, 'govt_phase_master_id');
    }

    public function tasks()
    {
        return $this->hasMany(GovtTemplateTask::class, 'govt_template_phase_id')->orderBy('sort_order');
    }
}
