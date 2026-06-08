<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InwardItems extends Model
{
    protected $table = 'inward_items';
    protected $fillable = [
        'inward_id',
        'item_id',
        'item_name',
        'category',
        'brand',
        'unit',
        'hsn_code',
        'purchase_price',
        'qty',
        'total_amount',
        'remark',
    ];
}
