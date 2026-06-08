<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BomSelection extends Model
{
    protected $table = 'bom_selections';

    protected $fillable = [
        'retail_engagement_task_id',
        'bom_master_id',
        'notes',
        'created_by',
    ];

    public function task()
    {
        return $this->belongsTo(RetailEngagementTask::class, 'retail_engagement_task_id');
    }

    public function bomMaster()
    {
        return $this->belongsTo(BomMaster::class, 'bom_master_id');
    }

    public function items()
    {
        return $this->hasMany(BomSelectionItem::class, 'bom_selection_id')->orderBy('sort_order')->orderBy('id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
