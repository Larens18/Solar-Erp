<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaskMaster extends Model
{
    use SoftDeletes, HasDynamicDependencies;

    protected $fillable = [
        'project_type_id',
        'project_name_id',
        'phase_id',
        'task_type',
        'remark',
    ];

    public function projectType()
    {
        return $this->belongsTo(ProjectType::class, 'project_type_id');
    }

    public function projectName()
    {
        return $this->belongsTo(ProjectNameMaster::class, 'project_name_id');
    }

    public function phase()
    {
        return $this->belongsTo(Phase::class, 'phase_id');
    }

    public function details()
    {
        return $this->hasMany(TaskMasterDetail::class, 'task_master_id');
    }
}
