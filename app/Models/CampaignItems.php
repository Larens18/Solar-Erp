<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignItems extends Model
{
    protected $fillable = [
        'campaign_id',
        'contact_id',
        'status',
        'sent_at',
        'response',
        'contact_name',
        'contact_number',
        'contact_email',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaigns::class, 'campaign_id');
    }

    public function contact()
    {
        return $this->belongsTo(RetailContact::class, 'contact_id');
    }
}
