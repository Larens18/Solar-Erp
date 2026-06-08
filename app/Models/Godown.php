<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


class Godown extends Model
{
    use SoftDeletes, HasDynamicDependencies;
    protected $table = 'godowns';

    protected $fillable = [
        'name',
        'contractor_id',
        'address',
        'pincode',
        'state',
        'city',
        'remark',
        'created_by',
    ];

    public function contractor()
    {
        return $this->belongsTo(Contractor::class, 'contractor_id');
    }

    /**
     * Relationship: Godown created by a User.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
