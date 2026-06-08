<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationLatLongMaster extends Model
{
    use HasFactory;

    protected $table = 'location_lat_long_masters';

    protected $fillable = [
        'item_master_margin',
        'office_name',
        'latitude',
        'longitude',
        'radius',
        'description',
    ];
}
