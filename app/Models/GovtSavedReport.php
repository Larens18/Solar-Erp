<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtSavedReport extends Model
{
    protected $table = 'govt_saved_reports';

    protected $fillable = [
        'govt_project_id',
        'name',
        'config',
        'created_by',
    ];

    protected $casts = [
        'config' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(GovtProject::class, 'govt_project_id');
    }
}
