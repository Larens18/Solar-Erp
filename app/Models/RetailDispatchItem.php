<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailDispatchItem extends Model
{
    protected $table = 'retail_dispatch_items';

    protected $fillable = [
        'retail_dispatch_id',
        'ref_type',
        'ref_id',
        'source_kit_id',
        'source_path',
        'qty',
        'remark',
    ];

    protected $casts = [
        'qty' => 'decimal:2',
    ];

    public function dispatch()
    {
        return $this->belongsTo(RetailDispatch::class, 'retail_dispatch_id');
    }

    public function item()
    {
        return $this->belongsTo(ItemMaster::class, 'ref_id')->withTrashed();
    }

    public function kit()
    {
        return $this->belongsTo(KitMaster::class, 'ref_id')->withTrashed();
    }

    public function refLabel(): string
    {
        if ($this->ref_type === 'kit') {
            return optional($this->kit)->kit_name ?? '#' . $this->ref_id;
        }
        return optional($this->item)->name ?? '#' . $this->ref_id;
    }
}
