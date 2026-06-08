<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrderItems extends Model
{
    protected $fillable = [
        'so_id',
        'quotation_item_id',
        'type',
        'ref_id',
        'hsn_code',
        'price',
        'qty',
        'unit',
        'quote_price',
        'sub_total',
        'gst_percent',
        'total_amount',
        'remarks_item',
        'category_capacity',
        'item_name',
    ];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'so_id');
    }

   
}
