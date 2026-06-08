<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtProject extends Model
{
    protected $table = 'govt_projects';

    protected $fillable = [
        'name',
        'description',
        'govt_project_template_id',
        'status',
        'estimated_start_date',
        'estimated_end_date',
        'actual_start_date',
        'actual_end_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'estimated_start_date' => 'date',
        'estimated_end_date'   => 'date',
        'actual_start_date'    => 'date',
        'actual_end_date'      => 'date',
    ];

    public function template()
    {
        return $this->belongsTo(GovtProjectTemplate::class, 'govt_project_template_id');
    }

    public function sites()
    {
        return $this->hasMany(GovtSite::class, 'govt_project_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
