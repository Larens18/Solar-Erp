<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class RetailTaskMaster extends Model
{
    protected $table = 'retail_task_masters';

    protected $fillable = [
        'retail_phase_master_id',
        'name',
        'status',
        'sort_order',
        'created_by',
    ];

    public function phaseMaster()
    {
        return $this->belongsTo(RetailPhaseMaster::class, 'retail_phase_master_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function form()
    {
        return $this->hasOne(RetailTaskMasterForm::class, 'retail_task_master_id');
    }

    /**
     * The form schema is locked when this task is used in any project
     * template that has at least one engagement (real project) created
     * from it. Editing the schema after submissions exist would corrupt
     * the data already collected.
     */
    public function isFormLocked(): bool
    {
        if (!$this->id) {
            return false;
        }

        return DB::table('retail_tasks')
            ->join('retail_phases', 'retail_phases.id', '=', 'retail_tasks.retail_phase_id')
            ->join('retail_engagements', 'retail_engagements.retail_project_id', '=', 'retail_phases.retail_project_id')
            ->where('retail_tasks.retail_task_master_id', $this->id)
            ->exists();
    }
}
