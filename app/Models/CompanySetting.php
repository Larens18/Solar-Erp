<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    use HasFactory;
    protected $table = 'company_settings';
    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'country',
        'state',
        'city',
        'address',
        'gst_no',
        'pan',
        'tan',
        'ac_number',
        'ifsc_code',
        'branch',
        'term_condition',
        'threshold_value',
        'shortage_value',
        'address_2',
        'mobile_number',
        'state_2',
        'city_2',
        'cin_no',
        'delivery_address',
        'pincode',

    ];
    public $timestamps = true; // Add this line
}
