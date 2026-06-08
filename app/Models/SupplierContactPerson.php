<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierContactPerson extends Model
{
    use SoftDeletes;

    // Table Name (Manual define kiya taaki Laravel pluralization error na de)
    protected $table = 'supplier_contact_people';

    // Mass assignment control
    protected $fillable = [
        'supplier_id',
        'contact_name',
        'contact_mobile',
        'contact_email',
    ];

    /**
     * Relationship back to Supplier
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
