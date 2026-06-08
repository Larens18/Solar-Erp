<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchemeMaster extends Model
{
    use SoftDeletes, HasDynamicDependencies;
    protected $fillable = [
        'scheme_name',
        'scheme_code',
        'project_type_id',
        'project_type',
        'remark',
        'status',
        'created_by',
    ];

    public function projectType()
    {
        return $this->belongsTo(ProjectType::class, 'project_type_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function projects()
    {
        return $this->hasMany(ProjectNameMaster::class, 'scheme_id');
    }
}
