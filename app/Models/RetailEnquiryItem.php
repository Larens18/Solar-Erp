<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEnquiryItem extends Model
{
     protected $fillable = [
        'enquiry_id',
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
        'status'];

  

    public function enquiry()
    {
        return $this->belongsTo(RetailEnquiry::class);
    }

    public function item()
    {
        return $this->belongsTo(ItemMaster::class, 'item_master_id');
    }
}
