<?php

namespace App\Models;

use Database\Factories\CampaignGroupContactsFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CampaignGroupContacts extends Model
{
    /** @use HasFactory<CampaignGroupContactsFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'group_name',
        'remark',
        'created_by',
    ];

    public function contactsitem()
    {
        return $this->hasMany(CampaignGroupContactItem::class, 'group_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }
}
