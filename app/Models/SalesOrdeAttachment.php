<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrdeAttachment extends Model
{
     protected $table = 'sales_order_attachments';
    protected $fillable = [
        'so_id',
        'file_path',
        'real_file_name',
        'remark',
    ];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'so_id');
    }
}
