<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractorContactPerson extends Model
{
    protected $table = 'contractor_contact_people'; // ✅ Fix table name

    protected $fillable = [
        'contractor_id',
        'contact_name',
        'contact_mobile',
        'contact_email',
    ];

    public function contractor()
    {
        return $this->belongsTo(Contractor::class);
    }
}
