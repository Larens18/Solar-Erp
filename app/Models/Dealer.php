<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dealer extends Model
{
    use SoftDeletes; //

    protected $table = 'dealers';

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'gst_no',
        'pan',
        'remarks',
        'address',
        'pincode',
        'state',
        'city',
        'user_id'
    ];

    /**
     * Relationship: A Customer can have multiple Contact Persons.
     */
    public function contactPersons(): HasMany
    {
        return $this->hasMany(DealerContactPerson::class);
    }

    /**
     * Relationship: A Dealer belongs to a User.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}

