<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DealerBomItem extends Model
{
    protected $fillable = [
        'dealer_bom_id',
        'sales_order_item_id',
        'item_type',
        'item_id',
        'item_name',
        'kit_id',
        'kit_name',
        'qty',
        'rem_qty',
        'dispatched_qty',
        'remark',
        'source',
        ];

    public function bom()
    {
        return $this->belongsTo(DealerBom::class, 'dealer_bom_id');
    }

    public function salesOrderItem()
    {
        return $this->belongsTo(SalesOrderItems::class, 'sales_order_item_id');
    }

    public function dispatchItems()
    {
        return $this->hasMany(DispatchItems::class, 'bom_item_id');
    }
}
