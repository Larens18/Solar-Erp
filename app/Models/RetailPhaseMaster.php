<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPhaseMaster extends Model
{
    protected $table = 'retail_phase_masters';

    protected $fillable = [
        'name',
        'status',
        'sort_order',
        'created_by',
    ];

    public function tasks()
    {
        return $this->hasMany(RetailTaskMaster::class, 'retail_phase_master_id')->orderBy('sort_order');
    }

    public function activeTasks()
    {
        return $this->tasks()->where('status', 'Active');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function projectPhases()
    {
        return $this->hasMany(RetailPhase::class, 'retail_phase_master_id');
    }
}
