<?php

namespace App\Models;

use Database\Factories\DispatchFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dispatch extends Model
{
    /** @use HasFactory<DispatchFactory> */
    use HasFactory;

    protected $table = 'dispatches';

    protected $fillable = [
        'dispatch_number',
        'dealer_bom_id',
        'created_by',
        'sale_order_id',
        'dispatch_date',
        'vehicle_number',
        'driver_name',
        'driver_phone',
        'lr_docket_number',
        'expected_delivery_date',
        'dispatched_by',
        'remarks',
    ];

    public function items()
    {
        return $this->hasMany(DispatchItems::class, 'dispatch_id');
    }

    public function attachments()
    {
        return $this->hasMany(DispatchAttachment::class, 'dispatch_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sale_order()
    {
        return $this->belongsTo(SalesOrder::class, 'sale_order_id', 'id');

    }

    public function bom()
    {
        return $this->belongsTo(DealerBom::class, 'dealer_bom_id');

    }

    public function dispatchedby()
    {
        return $this->belongsTo(User::class, 'dispatched_by');

    }
}
