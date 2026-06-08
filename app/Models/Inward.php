<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inward extends Model
{
    /** @use HasFactory<\Database\Factories\InwardFactory> */
    use HasFactory;
    protected $table = 'inwards';
    protected $fillable = [
        'inward_number',
        'supplier_id',
        'inward_date',
        'bill_no',
        'bill_date',
        'vehicle_number',
        'unloading_supervisor',
        'remarks',
        'created_by',
    ];
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function unloadingSupervisor()
    {
        return $this->belongsTo(User::class, 'unloading_supervisor');
    }
    public function items()
    {
        return $this->hasMany(InwardItems::class);
    }
    public function createdby()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
