<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contractor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'contractors';

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'gst_no',
        'specializations',
        'areas_of_operation',
        'remarks',
        'address',
        'pincode',
        'state',
        'city',
        'created_by'
    ];

    protected $casts = [
        'specializations' => 'array',
        'areas_of_operation' => 'array',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    /**
     * Get all contact persons for the contractor.
     */
    public function contactPersons(): HasMany
    {
        // Yahan 'contractor_id' aapki foreign key hai ContactPerson table mein
        return $this->hasMany(ContractorContactPerson::class, 'contractor_id', 'id');
    }
}
