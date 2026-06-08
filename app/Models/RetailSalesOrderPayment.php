<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSalesOrderPayment extends Model
{
    protected $table = 'retail_sales_order_payments';

    protected $fillable = [
        'so_id',
        'payment_type',
        'percentage',
        'remark',
    ];

    public function salesOrder()
    {
        return $this->belongsTo(RetailSalesOrder::class, 'so_id');
    }
}
