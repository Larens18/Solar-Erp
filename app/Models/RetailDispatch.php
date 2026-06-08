<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailDispatch extends Model
{
    protected $table = 'retail_dispatches';

    protected $fillable = [
        'retail_engagement_id',
        'retail_engagement_task_id',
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

    public function engagement()
    {
        return $this->belongsTo(RetailEngagement::class, 'retail_engagement_id');
    }

    public function task()
    {
        return $this->belongsTo(RetailEngagementTask::class, 'retail_engagement_task_id');
    }

    public function items()
    {
        return $this->hasMany(RetailDispatchItem::class, 'retail_dispatch_id');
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
