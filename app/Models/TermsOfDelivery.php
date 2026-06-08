<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermsOfDelivery extends Model
{
    protected $table = 'terms_of_deliveries';
   protected  $fillable = [
        'name',
        //  'description'
    ];
}
