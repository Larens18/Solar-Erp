<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailQuotation extends Model
{
    protected $fillable = [
        'quotation_no',
        'quotation_date',
        'contact_id',
        'contact_name',
        'enquiry_id',
        'created_by',
        'ship_to',
        'payment_terms',
        'delivery_terms',
        'dispatch_godown',
        'reference_no',
        'valid_till',
        'is_consignee',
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
        'delivery_note',
        'dispatch_doc_no',
        'delivery_note_date',
        'dispatched_through',
        'declaration',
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
        'parent_id',
        'revision_no',
        'revision_count',
        'remarks',
    ];

    public function FollowUpEnquiry()
    {
        return $this->hasMany(RetailFollowUp::class, 'quotation_id');
    }

    public function payments()
    {
        return $this->hasMany(RetailQuotationPayment::class);
    }

    public function attachments()
    {
        return $this->hasMany(RetailQuotationAttachment::class, 'quotation_id');
    }

    public function items()
    {
        return $this->hasMany(RetailQuotationItem::class, 'quotation_id');
    }

    public function contact()
    {
        return $this->belongsTo(RetailContact::class);
    }

    public function enquiry()
    {
        return $this->belongsTo(RetailEnquiry::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function parent()
    {
        return $this->belongsTo(RetailQuotation::class, 'parent_id');
    }

    public function revisions()
    {
        return $this->hasMany(RetailQuotation::class, 'parent_id')->orderBy('revision_no');
    }

    public function isRevision(): bool
    {
        return $this->parent_id !== null;
    }

    public function rootQuotation(): Quotation
    {
        return $this->parent_id ? $this->parent : $this;
    }

    public function getRoundOffAttribute()
    {
        $grandTotal = (float)$this->grand_total_amount;
        $taxable = (float)$this->taxable_amount;
        $tax = (float)$this->gst_tax_amount;
        $diff = $grandTotal - ($taxable + $tax);
        if (abs($diff) < 0.005) {
            return '0.00';
        }
        return $diff > 0 ? '+ ' . number_format($diff, 2) : '- ' . number_format(abs($diff), 2);
    }
}

