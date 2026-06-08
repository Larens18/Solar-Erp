<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailContact extends Model
{
    protected $table = 'retail_contacts';

    protected $appends = ['full_name', 'full_address'];

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'alternate_phone',
        'gender',
        'contact_type',
        'company_name',
        'designation',
        'address_line_1',
        'address_line_2',
        'district',
        'state',
        'pincode',
        'country',
        'source',
        'interest',
        'notes',
        'status',
        'created_by',
    ];

    public function getFullNameAttribute(): string
    {
        return trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
    }

    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address_line_1,
            $this->address_line_2,
            $this->district,
            $this->state,
            $this->pincode,
            $this->country,
        ]);
        return implode(', ', $parts);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
