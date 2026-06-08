<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DealerSalesOrderPayment extends Model
{
    use HasFactory;

    protected $table = 'dealer_sales_order_payments';

    protected $fillable = [

        'dealer_id',

        'sales_order_id',

        'payment_date',

        'remark',

        'total_amount',

        'payment_amount',

        'balance_amount',

        'previous_paid_amount',

        'payment_mode',

        'remark_item',

        'payment_number',
        'user_id',

    ];

    protected $casts = [

        'payment_date' => 'date',

        'total_amount' => 'decimal:2',

        'payment_amount' => 'decimal:2',

        'balance_amount' => 'decimal:2',

        'previous_paid_amount' => 'decimal:2',

    ];

    // ================= RELATIONS =================

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }
     public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
