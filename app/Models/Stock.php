<?php

namespace App\Models;

use Database\Factories\StockFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    /** @use HasFactory<StockFactory> */
    use HasFactory;

    protected $fillable = [
        'item_id',
        'item_name',
        'item_category',
        'brand',
        'unit',
        'hsn_code',
        'gst',
        'qty',
        'stock_entry_date',
        'opening_stock_qty',
        'available_stock',
        'purchase_price',
        'selling_price',
        'remarks',
        'total_purchase_price',
        'total_selling_price',
        'inward_id',
        'inward_item_id',
    ];
}
