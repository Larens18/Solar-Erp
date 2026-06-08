<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSalesOrderAttachment extends Model
{
    protected $table = 'retail_sales_order_attachments';

    protected $fillable = [
        'so_id',
        'file_path',
        'real_file_name',
        'remark',
    ];

    public function salesOrder()
    {
        return $this->belongsTo(RetailSalesOrder::class, 'so_id');
    }
}
