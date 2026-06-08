<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppSendLogs extends Model
{
    protected $table = 'whatsapp_send_logs';

    protected $fillable = [
        'campaign_id',
        'contact_id',
        'contact_name',
        'contact_number',
        'message',
        'response',
        'status',
        'created_by',
        'dealer_dispatch_id',
        'dealer_quotation_id',
        'dealer_sales_id',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaigns::class, 'campaign_id');
    }

    public function contact()
    {
        return $this->belongsTo(RetailContact::class, 'contact_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dealer_quotation()
    {
        return $this->belongsTo(Quotation::class, 'dealer_quotation_id');
    }

    public function dealer_sales()
    {
        return $this->belongsTo(SalesOrder::class, 'dealer_sales_id');
    }

    public function dealer_dispatch()
    {
        return $this->belongsTo(Dispatch::class, 'dealer_dispatch_id');
    }
}
