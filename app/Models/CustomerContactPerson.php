<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerContactPerson extends Model
{

    protected $table = 'customer_contact_people';

    protected $fillable = [
        'customer_id',
        'contact_name',
        'contact_mobile',
        'contact_email'
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
