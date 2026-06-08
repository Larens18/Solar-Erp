<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DealerBom extends Model
{
    // use SoftDeletes;

    protected $fillable = ['bom_number', 'sales_order_id', 'created_by', 'notes'];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items()
    {
        return $this->hasMany(DealerBomItem::class, 'dealer_bom_id');
    }
}
