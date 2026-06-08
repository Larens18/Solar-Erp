<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitItem extends Model
{
    protected $fillable = [
        'kit_id',
        'category_id',
        'item_id',
        'child_kit_id',
        'brand_id',
        'unit_id',
        'qty',
        'purchaseprice',
        'sellingprice',
        'remark',
    ];

    public function item()
    {
        return $this->belongsTo(ItemMaster::class, 'item_id')->withTrashed();
    }

    public function childKit()
    {
        return $this->belongsTo(KitMaster::class, 'child_kit_id')->withTrashed();
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id')->withTrashed();
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id')->withTrashed();
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id')->withTrashed();
    }
}
