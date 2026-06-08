<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemMaster extends Model
{
    use SoftDeletes, HasDynamicDependencies;

    protected $fillable = [
        'name',
        'category_id',
        'brand_id',
        'unit_id',
        'hsn_code',
        'gst_percent',
        'purchase_price',
        'selling_price',
        'margin_percentage',
        'remarks',
        'effective_date',
        'status',
    ];


    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class)->withTrashed();
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class)->withTrashed();
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class)->withTrashed();
    }

    public function kitItems()
    {
        return $this->hasMany(KitItem::class, 'item_id');
    }

    public function enquiryItems()
    {
        return $this->hasMany(EnquiryItem::class, 'ref_id')->where('type', 'ItemMaster');
    }

    public function quotationItems()
    {
        return $this->hasMany(QuotationItem::class, 'ref_id')->where('type', 'ItemMaster');
    }

    public function itemStore()
    {
        return $this->hasOne(ItemStore::class, 'item_id');
    }

    public function getHsnGstDetails()
    {
        $today = now()->format('Y-m-d');

        $hsn = HsnMaster::where('hsn_code', $this->hsn_code)
            ->whereDate('effective_date', '<=', $today)
            ->orderByDesc('effective_date')
            ->first();

        if (! $hsn) {
            return null;
        }

        return [
            'gst' => $hsn->gst,
            'effective_date' => $hsn->effective_date,
            'effective_date_formatted' => date('d-m-Y', strtotime($hsn->effective_date)),
        ];
    }
}
