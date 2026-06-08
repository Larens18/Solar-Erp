<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlaceholderMaster extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'phone',
        'alternate_phone',
        'email',
    ];
}
