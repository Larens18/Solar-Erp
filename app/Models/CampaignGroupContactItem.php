<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignGroupContactItem extends Model
{
      protected $fillable = [
        'group_id',
        'contact_id',
        'contact_number',
    ];

    public function group()
    {
        return $this->belongsTo(CampaignGroupContacts::class, 'group_id');
    }
    public function contact()
    {
        return $this->belongsTo(RetailContact::class, 'contact_id');
    }
}
