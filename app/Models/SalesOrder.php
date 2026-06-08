<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    protected $fillable = [
        'sales_order_number',
        'quotation_id',
        'dealer_id',
        'enquiry_id',
        'source',
        'sales_order_date',
        'delivery_date',

        'total_sub',
        'taxable_amount',
        'total_gst_percent',
        'gst_tax_amount',
        'grand_total_amount',

        'total_items',
        'total_kits',

        'cgst_amount',
        'sgst_amount',
        'igst_amount',
        'cgst_cgst_percent',
        'sgst_sgst_percent',
        'igst_igst_percent',

        'consignee_name',
        'consignee_mobile',
        'consignee_gst',
        'consignee_address',
        'consignee_pincode',
        'consignee_city',
        'consignee_state',
        'consignee_state_code',

        'buyer_name',
        'buyer_mobile',
        'buyer_gst',
        'buyer_address',
        'buyer_pincode',
        'buyer_city',
        'buyer_state',
        'buyer_state_code',

        'place_of_supply',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    public function payments()
    {
        return $this->hasMany(SalesOrdePayment::class, 'so_id');
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }

    public function attachments()
    {
        return $this->hasMany(SalesOrdeAttachment::class, 'so_id');
    }

    public function items()
    {
        return $this->hasMany(SalesOrderItems::class, 'so_id');
    }

    public function dealer_payment()
    {
        return $this->hasMany(DealerSalesOrderPayment::class, 'sales_order_id');
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class, 'dealer_id');
    }

    public function boms()
    {
        return $this->hasMany(DealerBom::class, 'sales_order_id');
    }

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class, 'enquiry_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getRoundOffAttribute()
    {
        $grandTotal = (float) $this->grand_total_amount;
        $taxable = (float) $this->taxable_amount;
        $tax = (float) $this->gst_tax_amount;
        $diff = $grandTotal - ($taxable + $tax);
        if (abs($diff) < 0.005) {
            return '0.00';
        }

        return $diff > 0 ? '+ '.number_format($diff, 2) : '- '.number_format(abs($diff), 2);
    }
}
