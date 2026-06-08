<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtBomSelection extends Model
{
    protected $table = 'govt_bom_selections';

    protected $fillable = [
        'govt_site_task_id',
        'bom_master_id',
        'notes',
        'created_by',
    ];

    public function task()
    {
        return $this->belongsTo(GovtSiteTask::class, 'govt_site_task_id');
    }

    public function bomMaster()
    {
        return $this->belongsTo(BomMaster::class, 'bom_master_id');
    }

    public function items()
    {
        return $this->hasMany(GovtBomSelectionItem::class, 'govt_bom_selection_id')->orderBy('sort_order')->orderBy('id');
    }
}
