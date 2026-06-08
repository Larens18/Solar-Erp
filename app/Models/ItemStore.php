<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemStore extends Model
{
    protected $fillable = [
        'item_name',
        'item_id',
        'category',
        'unit',
        'hsn',
        'available_qty',
        'purchase_value',
        'selling_value',
        'total_purchase_price',
        'total_selling_price',
        'inward_id',
        'inward_item_id',
    ];
}
