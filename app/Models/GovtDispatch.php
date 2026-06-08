<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtDispatch extends Model
{
    protected $table = 'govt_dispatches';

    protected $fillable = [
        'govt_site_id',
        'govt_site_task_id',
        'dispatch_no',
        'dispatched_at',
        'status',
        'notes',
        'data',
        'approved_at',
        'approved_by',
        'created_by',
    ];

    protected $casts = [
        'dispatched_at' => 'date',
        'data'          => 'array',
        'approved_at'   => 'datetime',
    ];

    /** Statuses that consume BOM allocation (block over-dispatch). */
    public const ALLOCATING = ['Pending', 'Approved'];

    public function site()
    {
        return $this->belongsTo(GovtSite::class, 'govt_site_id');
    }

    public function task()
    {
        return $this->belongsTo(GovtSiteTask::class, 'govt_site_task_id');
    }

    public function items()
    {
        return $this->hasMany(GovtDispatchItem::class, 'govt_dispatch_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
