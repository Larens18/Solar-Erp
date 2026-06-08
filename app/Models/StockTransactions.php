<?php

namespace App\Models;

use Database\Factories\StockTransactionsFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransactions extends Model
{
    /** @use HasFactory<StockTransactionsFactory> */
    use HasFactory;

    protected $fillable = [

        'transaction_no',
        'transaction_date',
        'item_id',
        'item_name',
        'transaction_type',
        'qty',
        'before_stock',
        'after_stock',
        'purchase_price',
        'selling_price',
        'created_by',
        'remarks',
        'total_purchase_price',
        'total_selling_price',
        'stock_id',
        'operation',
        'inward_id',
        'inward_item_id',
        'dispatch_id',
        'dispatch_item_id',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function item()
    {
        return $this->belongsTo(ItemMaster::class, 'item_id');
    }

    public function inward()
    {
        return $this->belongsTo(Inward::class, 'inward_id');
    }

    public function outward()
    {
        return $this->belongsTo(Dispatch::class, 'dispatch_id');
    }
}
