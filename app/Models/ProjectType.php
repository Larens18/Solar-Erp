<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectType extends Model
{
    use SoftDeletes, HasDynamicDependencies;

    protected $table = 'project_types';

    protected $fillable = [
        'project_id',
        'name',
        'remark',
    ];

    public function project()
    {
        return $this->belongsTo(ProjectNameMaster::class, 'project_id');
    }

    public function taskMasters()
    {
        return $this->hasMany(TaskMaster::class, 'project_type_id');
    }

    public function schemeMasters()
    {
        return $this->hasMany(SchemeMaster::class, 'project_type_id');
    }

    public function projects()
    {
        return $this->hasMany(ProjectNameMaster::class, 'project_type_id');
    }
}
