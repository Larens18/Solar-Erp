<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSalesOrderItem extends Model
{
    protected $table = 'retail_sales_order_items';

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
        'item_name',
        'remarks_item',
        'category_capacity',
    ];

    public function salesOrder()
    {
        return $this->belongsTo(RetailSalesOrder::class, 'so_id');
    }
}
