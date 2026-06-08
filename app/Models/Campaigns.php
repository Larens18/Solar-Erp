<?php

namespace App\Models;

use Database\Factories\CampaignsFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaigns extends Model
{
    /** @use HasFactory<CampaignsFactory> */
    use HasFactory;

    protected $table = 'campaigns';

    protected $fillable = [

        'campaign_name',

        'campaign_type',

        'group_id',

        'template_id',

        'message',

        'schedule_at',

        'status',

        'created_by',
    ];

    protected $casts = [

        'schedule_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Campaign Items
     */
    public function items()
    {
        return $this->hasMany(
            CampaignItems::class,
            'campaign_id'
        );
    }

    /**
     * WhatsApp Template
     */
    public function template()
    {
        return $this->belongsTo(
            WhatsAppTemplate::class,
            'template_id'
        );
    }

    /**
     * Contact Group
     */
    public function group()
    {
        return $this->belongsTo(
            CampaignGroupContacts::class,
            'group_id'
        );
    }

    /**
     * Created User
     */
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /**
     * Total Contacts Count
     */
    public function getTotalContactsAttribute()
    {
        return $this->items()->count();
    }

    /**
     * Delivered Contacts Count
     */
    public function getDeliveredCountAttribute()
    {
        return $this->items()
            ->where('status', 'delivered')
            ->count();
    }

    /**
     * Failed Contacts Count
     */
    public function getFailedCountAttribute()
    {
        return $this->items()
            ->where('status', 'failed')
            ->count();
    }

    /**
     * Pending Contacts Count
     */
    public function getPendingCountAttribute()
    {
        return $this->items()
            ->where('status', 'pending')
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Campaign Type Badge
     */
    public function getCampaignTypeBadgeAttribute()
    {
        if ($this->campaign_type == 'direct') {

            return '
                <span class="badge bg-primary">
                    Direct
                </span>
            ';
        }

        return '
            <span class="badge bg-info">
                Group
            </span>
        ';
    }

    /**
     * Status Badge
     */
    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {

            case 'completed':

                return '
                    <span class="badge bg-success">
                        Completed
                    </span>
                ';

            case 'failed':

                return '
                    <span class="badge bg-danger">
                        Failed
                    </span>
                ';

            case 'sending':

                return '
                    <span class="badge bg-primary">
                        Sending
                    </span>
                ';

            case 'queued':

                return '
                    <span class="badge bg-info">
                        Queued
                    </span>
                ';

            default:

                return '
                    <span class="badge bg-warning">
                        Pending
                    </span>
                ';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Active Campaigns
     */
    // public function scopeActive($query)
    // {
    //     return $query->whereNull('deleted_at');
    // }

    /**
     * Pending Campaigns
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Completed Campaigns
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
