<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetailFollowUp extends Model
{
    use HasFactory;

    protected $table = 'retail_follow_ups';

    protected $fillable = [
        'contact_id',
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

     public function contact()
    {
        return $this->belongsTo(RetailContact::class);
    }

    public function FollowUpEnquiry()
    {
        return $this->belongsTo(RetailEnquiry::class, 'enquiry_id');
    }

    public function FollowUpQuotation()
    {
        return $this->belongsTo(RetailQuotation::class, 'quotation_id');
    }

    public function followedBy()
    {
        return $this->belongsTo(User::class, 'follow_by');
    }
}
