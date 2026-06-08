<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailProject extends Model
{
    protected $table = 'retail_projects';

    protected $fillable = [
        'name',
        'description',
        'status',
        'created_by',
    ];

    public function phases()
    {
        return $this->hasMany(RetailPhase::class, 'retail_project_id')->orderBy('sort_order');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
