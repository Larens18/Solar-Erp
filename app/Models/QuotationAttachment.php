<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotationAttachment extends Model
{
    protected $fillable = [
        'file_path',
        'quotation_id',
        'remark',
        'real_file_name',
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }
}
