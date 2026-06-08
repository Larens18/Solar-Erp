<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetailSalesOrderPaymentRecord extends Model
{
    use HasFactory;

    protected $table = 'retail_sales_order_payment_records';

    protected $fillable = [

        'dealer_id',
        'contact_id',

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

    public function contact()
    {
        return $this->belongsTo(RetailContact::class, 'contact_id');
    }

    public function salesOrder()
    {
        return $this->belongsTo(RetailSalesOrder::class, 'sales_order_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
