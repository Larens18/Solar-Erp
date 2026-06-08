<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailEnquiryAttachment extends Model
{
    protected $fillable = [
        'file_path',
        'enquiry_id',
        'remark',
        'real_file_name',
    ];

    public function quotation()
    {
        return $this->belongsTo(RetailEnquiry::class);
    }
}
