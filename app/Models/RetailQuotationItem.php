<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailQuotationItem extends Model
{
    protected $fillable = [
        'quotation_id',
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

    // 🔹 Relation
    public function quotation()
    {
        return $this->belongsTo(RetailQuotation::class, 'quotation_id');
    }
     
}
