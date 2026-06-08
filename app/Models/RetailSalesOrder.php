<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSalesOrder extends Model
{
    protected $table = 'retail_sales_orders';

    protected $fillable = [
        'sales_order_number',
        'quotation_id',
        'enquiry_id',
        'contact_id',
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

    protected $dates = ['approved_at'];

    public function quotation()
    {
        return $this->belongsTo(RetailQuotation::class, 'quotation_id');
    }

    public function enquiry()
    {
        return $this->belongsTo(RetailEnquiry::class, 'enquiry_id');
    }

    public function contact()
    {
        return $this->belongsTo(RetailContact::class, 'contact_id');
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class, 'dealer_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(RetailSalesOrderItem::class, 'so_id');
    }

    public function payments()
    {
        return $this->hasMany(RetailSalesOrderPayment::class, 'so_id');
    }

    public function attachments()
    {
        return $this->hasMany(RetailSalesOrderAttachment::class, 'so_id');
    }

    public function getRoundOffAttribute()
    {
        $gstAmount = $this->gst_tax_amount ?? 0;
        $taxableAmount = $this->taxable_amount ?? 0;
        $grandTotal = $this->grand_total_amount ?? 0;

        return round($grandTotal - ($taxableAmount + $gstAmount), 2);
    }
}
