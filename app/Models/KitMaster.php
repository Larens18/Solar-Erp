<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KitMaster extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kit_name',
        'capacity',
        'description',
        'hsn_code',
        'purchase_price',
        'selling_price',
        'kit_price',
        'qty',
        'gst_percent',
        'unit_id',
        'remark',
    ];


    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function items()
    {
        return $this->hasMany(KitItem::class, 'kit_id');
    }

    /**
     * Flatten this kit (and any nested sub-kits) into a list of plain item
     * rows. Quantities multiply down the chain and each row records the
     * kit path it came from so the UI can show "from child kit X".
     *
     * @param  float  $multiplier  qty multiplier inherited from parent kit/BOM
     * @param  array  $path        kit names from the root down to here
     * @param  array  $visited     kit ids already expanded (loop guard)
     * @return array<int, array{ref_id:int,label:string,qty:float,remark:string,path:array}>
     */
    public function expandToItems(float $multiplier = 1, array $path = [], array $visited = []): array
    {
        if (in_array($this->id, $visited, true)) {
            return []; // cyclic kit reference — stop
        }
        $visited[] = $this->id;

        $rows = [];
        foreach ($this->items()->with(['item', 'childKit'])->get() as $ki) {
            $qty = (float) ($ki->qty ?: 1) * $multiplier;

            if ($ki->child_kit_id && $ki->childKit) {
                $rows = array_merge($rows, $ki->childKit->expandToItems(
                    $qty,
                    array_merge($path, [$ki->childKit->kit_name]),
                    $visited
                ));
            } elseif ($ki->item_id) {
                $rows[] = [
                    'ref_id' => (int) $ki->item_id,
                    'label'  => optional($ki->item)->name ?? ('#' . $ki->item_id),
                    'qty'    => $qty,
                    'remark' => (string) ($ki->remark ?? ''),
                    'path'   => $path,
                ];
            }
        }

        return $rows;
    }

    public function enquiryItems()
    {
        return $this->hasMany(EnquiryItem::class, 'ref_id')->where('type', 'kit');
    }

    public function quotationItems()
    {
        return $this->hasMany(QuotationItem::class, 'ref_id')->where('type', 'kit');
    }

    public function getHsnGstDetails()
    {
        $today = now()->format('Y-m-d');

        $hsn = HsnMaster::where('hsn_code', $this->hsn_code)
            ->whereDate('effective_date', '<=', $today)
            ->orderByDesc('effective_date')
            ->first();

        if (! $hsn) {
            return null;
        }

        return [
            'gst' => $hsn->gst,
            'effective_date' => $hsn->effective_date,
            'effective_date_formatted' => date('d-M-Y', strtotime($hsn->effective_date)),
        ];
    }
}
