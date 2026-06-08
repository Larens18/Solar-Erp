<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovtBomMasterItem extends Model
{
    protected $table = 'govt_bom_master_items';

    protected $fillable = [
        'govt_bom_master_id',
        'ref_type',
        'ref_id',
        'source_kit_id',
        'source_path',
        'qty',
        'remark',
        'sort_order',
    ];

    protected $casts = [
        'qty' => 'decimal:2',
    ];

    public function master()
    {
        return $this->belongsTo(GovtBomMaster::class, 'govt_bom_master_id');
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
