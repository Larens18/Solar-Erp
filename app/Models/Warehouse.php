<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Warehouse extends Model
{
    use HasFactory, SoftDeletes, HasDynamicDependencies;

    protected $table = 'warehouses'; // Explicitly defining the table name
    /**
     * The attributes that are mass assignable.
     * Including all fields from the "Warehouse DETAILS" UI section.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'incharge_id',
        'incharge_mobile_no',
        'gst_no',
        'pan',
        'address',
        'city',
        'state',
        'pincode',
        'remarks',
        'created_by',
    ];


    /**
     * Relationship: Warehouse belongs to an Incharge (User).
     */
    public function incharge()
    {
        return $this->belongsTo(User::class, 'incharge_id');
    }

    /**
     * Relationship: Warehouse created by a User.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    /**
     * The attributes that should be mutated to dates.
     * Required for older Laravel versions; newer versions handle deleted_at automatically.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];
    
    /**
     * Scope a query to only include active warehouses.
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Relationship: Warehouse belongs to a State (based on name).
     */
    public function stateDetails()
    {
        return $this->belongsTo(State::class, 'state', 'name');
    }
}
