<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrdePayment extends Model
{
     protected $table = 'sales_order_payments';
    protected $fillable = [
        'so_id',
        'payment_type',
        'percentage',
        'remark',
    ];
}
