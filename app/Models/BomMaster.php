<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BomMaster extends Model
{
    protected $table = 'bom_masters';

    protected $fillable = [
        'name',
        'description',
        'status',
        'created_by',
    ];

    public function items()
    {
        return $this->hasMany(BomMasterItem::class, 'bom_master_id')->orderBy('sort_order')->orderBy('id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
