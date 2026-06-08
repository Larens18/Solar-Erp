<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtProjectTemplate extends Model
{
    protected $table = 'govt_project_templates';

    protected $fillable = [
        'name',
        'description',
        'site_form',
        'status',
        'created_by',
    ];

    protected $casts = [
        'site_form' => 'array',
    ];

    public function phases()
    {
        return $this->hasMany(GovtTemplatePhase::class, 'govt_project_template_id')->orderBy('sort_order');
    }

    public function projects()
    {
        return $this->hasMany(GovtProject::class, 'govt_project_template_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
