<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEnquiry extends Model
{
    protected $fillable = ['enq_no',
        'dealer_id',
        'dealer_mobile',
        'dealer_email',
        'dealer_state',
        'dealer_city',
        'contact_id',
        'contact_name',
        'contact_mobile',
        'contact_email',
        'contact_state',
        'user_id',
        'source',
        'enq_date',
        'status',
        'priority',
        'remarks',
        'last_followup_date',
        'next_followup_date',
        'net_amount',
        'enquiry_name',
        'enquiry_description',
        'enquiry_created_by',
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
    ];

    public function attachments()
    {
        return $this->hasMany(RetailEnquiryAttachment::class, 'enquiry_id');
    }

    public function quotation()
    {
        return $this->hasOne(RetailQuotation::class, 'enquiry_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'enquiry_created_by');
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function contact()
    {
        return $this->belongsTo(RetailContact::class);
    }

    public function rm()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(RetailEnquiryItem::class, 'enquiry_id');
    }

    public function followups()
    {
        return $this->hasMany(RetailFollowUp::class, 'enquiry_id')->latest();
    }

    public function getEnquiryAmountAttribute()
    {
        return round($this->items->sum('amount'), 2);
    }

    public function FollowUpEnquiry()
    {
        return $this->hasMany(RetailFollowUp::class, 'enquiry_id');
    }

    public function getGoodsCountAttribute()
    {
        return $this->items->count();
    }

    public function getItemsSummaryAttribute()
    {
        $items = $this->items;
        $total = $items->count();

        if ($total === 0) {
            return '—';
        }

        if ($total <= 2) {
            return $items->map(fn ($i) => "{$i->category_capacity} × {$i->qty}"
            )->implode(', ');
        }

        return "Mixed — {$total} line items";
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
