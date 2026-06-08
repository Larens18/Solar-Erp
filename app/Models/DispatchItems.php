<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DispatchItems extends Model
{
    protected $table = 'dispatch_items';

    protected $fillable = [
        'dispatch_id',
        'type',
        'item_name',
        'bom_item_id',
        'item_id',
        'kit_id',
        'dispatch_qty',
        'remark',
    ];

    public function dispatch()
    {
        return $this->belongsTo(Dispatch::class, 'dispatch_id');
    }

    public function bomItem()
    {
        return $this->belongsTo(DealerBomItem::class, 'bom_item_id');
    }
}
