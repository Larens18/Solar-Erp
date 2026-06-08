<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailQuotationPayment extends Model
{
    protected $fillable = [
        'retail_quotation_id',
        'payment_type',
        'percentage',
        'remark',
    ];

    public function retailQuotation()
    {
        return $this->belongsTo(RetailQuotation::class);
    }
}
