<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewLeadSourceMaster extends Model
{
    use HasFactory;

    protected $table = 'lead_source_masters';

    protected $fillable = [
        'source_name',
        'status',
        'remark',
        'created_by',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
