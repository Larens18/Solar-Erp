<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockTransaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'transaction_no',
        'transaction_date',
        'item_id',
        'item_name',
        'brand',
        'stock_id',
        'transaction_type',
        'qty',
        'before_stock',
        'after_stock',
        'purchase_price',
        'total_purchase_price',
        'selling_price',
        'total_selling_price',
        'created_by',
        'operation',
        'remarks',
        'inward_id',
        'inward_item_id',
        'dispatch_id',
        'dispatch_item_id',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'qty' => 'decimal:2',
        'before_stock' => 'decimal:2',
        'after_stock' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'total_purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'total_selling_price' => 'decimal:2',
    ];

    public function item()
    {
        return $this->belongsTo(ItemMaster::class, 'item_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
