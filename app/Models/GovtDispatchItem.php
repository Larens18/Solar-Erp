<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtDispatchItem extends Model
{
    protected $table = 'govt_dispatch_items';

    protected $fillable = [
        'govt_dispatch_id',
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
        return $this->belongsTo(GovtDispatch::class, 'govt_dispatch_id');
    }

    public function item()
    {
        return $this->belongsTo(ItemMaster::class, 'ref_id')->withTrashed();
    }

    public function refLabel(): string
    {
        return optional($this->item)->name ?? '#' . $this->ref_id;
    }
}
