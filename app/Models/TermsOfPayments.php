<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermsOfPayments extends Model
{
    protected $table = 'terms_of_payments';
    protected $fillable = [
        'name',
        // 'description'
    ];
}
