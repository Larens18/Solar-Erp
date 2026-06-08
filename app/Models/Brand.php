<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory, SoftDeletes, HasDynamicDependencies;

    protected $table = 'brands';

    protected $fillable = [
        'name',
        'created_by',
        'remark',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function items()
    {
        return $this->hasMany(ItemMaster::class, 'brand_id');
    }

    public function kitItems()
    {
        return $this->hasMany(KitItem::class, 'brand_id');
    }
}
