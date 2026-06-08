<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPhase extends Model
{
    protected $table = 'retail_phases';

    protected $fillable = [
        'retail_project_id',
        'retail_phase_master_id',
        'sort_order',
    ];

    public function project()
    {
        return $this->belongsTo(RetailProject::class, 'retail_project_id');
    }

    public function phaseMaster()
    {
        return $this->belongsTo(RetailPhaseMaster::class, 'retail_phase_master_id');
    }

    public function tasks()
    {
        return $this->hasMany(RetailTask::class, 'retail_phase_id')->orderBy('sort_order');
    }
}
