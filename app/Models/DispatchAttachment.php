<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DispatchAttachment extends Model
{
    protected $fillable = [
        'file_path',
        'dispatch_id',
        'remark',
        'real_file_name',
    ];

    public function dispatch()
    {
        return $this->belongsTo(Dispatch::class);
    }
}
