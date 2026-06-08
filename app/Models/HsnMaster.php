<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HsnMaster extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'hsn_code',
        'gst',
        'effective_date',
        'remark',
        'created_by',
    ];

    /**
     * Get the user who created this HSN record.
     */
    public function kit()
    {
        return $this->hasMany(KitMaster::class, 'hsn_code', 'hsn_code');
    }

    public function item()
    {
        return $this->hasMany(ItemMaster::class, 'hsn_code', 'hsn_code');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
