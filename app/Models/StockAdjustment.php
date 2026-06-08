<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustment extends Model
{
    protected $fillable = [
        'adjustment_date',
        'adjustment_number',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'adjustment_date' => 'date',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(StockAdjustmentItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function generateAdjustmentNumber()
    {
        $date = now();
        $yearMonth = $date->format('ym');

        $lastAdjustment = self::whereDate('created_at', $date->today())
            ->latest('id')
            ->first();

        $sequence = ($lastAdjustment ? intval(substr($lastAdjustment->adjustment_number, -4)) : 0) + 1;

        return 'STKADJ-' . $yearMonth . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
