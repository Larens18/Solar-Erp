<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use SoftDeletes; //

    protected $table = 'customers';

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'type',
        'gst_no',
        'remarks',
        'address',
        'pincode',
        'state',
        'city'
    ];

    /**
     * Relationship: A Customer can have multiple Contact Persons.
     */
    public function contactPersons(): HasMany
    {
        return $this->hasMany(CustomerContactPerson::class);
    }

    
}
