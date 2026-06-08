<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'dealer_id',
        'enquiry_id',
        'quotation_id',
        'follow_by',
        'follow_type',
        'follow_date',
        'follow_time',
        'follow_client_name',
        'follow_client_mobile',
        'follow_client_email',
        'follow_remarks',
    ];

      public $timestamps = false; 
    // Relationships

     public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function FollowUpEnquiry()
    {
        return $this->belongsTo(Enquiry::class, 'enquiry_id');
    }

    public function FollowUpQuotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }

    public function followedBy()
    {
        return $this->belongsTo(User::class, 'follow_by');
    }
}
