<?php

namespace App\Models;

use Database\Factories\PackinglistFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Packinglist extends Model
{
    /** @use HasFactory<PackinglistFactory> */
    use HasFactory;

    protected $fillable = [
        'packing_number',
        'so_id',
        'so_item_id',
        'type',
        'ref_id',
        'hsn_code',
        'price',
        'qty',
        'unit',
        'so_price',
        'sub_total',
        'gst_percent',
        'total_amount',
        'remarks_item',
        'category_capacity',
        'remarks',
        'statr_date',
        'end_date',
        'user_id',
    ];
}
