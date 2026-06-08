<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnquiryFollowup extends Model
{
    protected $fillable = [
        'enquiry_id',
        'followup_date',
        'next_followup_date',
        'remarks',
        'added_by',
    ];

    protected $casts = [
        'followup_date' => 'date',
        'next_followup_date' => 'date',
    ];

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class);
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
