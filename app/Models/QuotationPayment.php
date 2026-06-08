<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotationPayment extends Model
{
    protected $fillable = [
        'quotation_id',
        'payment_type',
        'percentage',
        'remark',
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }
}
