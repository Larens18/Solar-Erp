<?php

namespace App\Models;

use Database\Factories\WhatsAppScheduleReminderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppScheduleReminder extends Model
{
    /** @use HasFactory<WhatsAppScheduleReminderFactory> */
    use HasFactory;

    protected $table = 'whatsapp_schedule_reminders';
    protected $fillable = [
        'campaign_id',
        'schedule_at',
        'reminder_at',
        'reminder_note',
        'created_by',
        'status',
        'dealer_quotation_id',
        'dealer_sales_id',
        'dealer_dispatch_id',
        'message',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaigns::class, 'campaign_id');
    }
    public function creator()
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
