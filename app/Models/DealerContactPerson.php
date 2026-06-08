<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DealerContactPerson extends Model
{
    protected $table = 'dealer_contact_people';

    protected $fillable = [
        'dealer_id',
        'contact_name',
        'contact_mobile',
        'contact_email'
    ];

    public function dealer  (): BelongsTo
    {
        return $this->belongsTo(Dealer::class);
    }
}
