<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('whatsapp_schedule_reminders', function (Blueprint $table) {
            $table->id();
            $table->string('campaign_id')->nullable();
            $table->datetime('schedule_at');
            $table->datetime('reminder_at')->nullable();
            $table->string('reminder_note')->nullable();
            $table->string('created_by')->nullable();
            $table->string('status')->nullable();
            $table->string('dealer_quotation_id')->nullable();
            $table->string('dealer_sales_id')->nullable();
            $table->string('dealer_dispatch_id')->nullable();
            $table->longText('message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_schedule_reminders');
    }
};
