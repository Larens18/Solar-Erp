<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, SoftDeletes, HasDynamicDependencies;

    protected $table = 'categories';

    protected $fillable = [
        'name',
        'category_code',
        'created_by',
        'remark',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function items()
    {
        return $this->hasMany(ItemMaster::class, 'category_id');
    }

    public function kitItems()
    {
        return $this->hasMany(KitItem::class, 'category_id');
    }
}
