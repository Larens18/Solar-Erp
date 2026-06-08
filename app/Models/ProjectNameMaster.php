<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectNameMaster extends Model
{
    use HasDynamicDependencies, SoftDeletes;

    protected $table = 'project_name_masters';

    protected $fillable = [
        'name',
        'project_name_code',
        'scheme_id',
        'scheme_name',
        'project_type_id',
        'project_type',
        'remark',
        'created_by',
    ];

    public function scheme()
    {
        return $this->belongsTo(SchemeMaster::class, 'scheme_id');
    }

    public function projectType()
    {
        return $this->belongsTo(ProjectType::class, 'project_type_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function projectTypes()
    {
        return $this->hasMany(ProjectType::class, 'project_id');
    }

    public function taskMasters()
    {
        return $this->hasMany(TaskMaster::class, 'project_name_id');
    }
}
