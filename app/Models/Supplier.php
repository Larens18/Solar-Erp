<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use SoftDeletes;

    // Table Name (Safe side define kar rahe hain)
    protected $table = 'suppliers';

    // Mass assignment control
    protected $fillable = [
        'name',
        'mobile',
        'email',
        'gst_no',
        'remarks',

        'address',
        'pincode',
        'state',
        'city',
    ];

    /**
     * Relationship with Contact Persons
     */
    public function contactPersons(): HasMany
    {
        return $this->hasMany(SupplierContactPerson::class, 'supplier_id');
    }
}
