<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes, HasDynamicDependencies;

    protected $table = 'units';

    protected $fillable = [
        'name',
        'code',
        'type',
        'is_allowed',
        'decimal_point',
        'created_by',
        'remarks'
    ];


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function items()
    {
        return $this->hasMany(ItemMaster::class, 'unit_id');
    }

    public function kitItems()
    {
        return $this->hasMany(KitItem::class, 'unit_id');
    }

    public function enquiryItems()
    {
        return $this->hasMany(EnquiryItem::class, 'unit');
    }

    public function quotationItems()
    {
        return $this->hasMany(QuotationItem::class, 'unit');
    }
}
