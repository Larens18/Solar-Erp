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
        Schema::create('whatsapp_send_logs', function (Blueprint $table) {
            $table->id();
            $table->string('campaign_id')->nullable();
            $table->string('contact_id')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('message')->nullable();
            $table->longText('response')->nullable();
            $table->string('status')->nullable();
            $table->string('created_by')->nullable();
            $table->string('dealer_quotation_id')->nullable();
            $table->string('dealer_dispatch_id')->nullable();
            $table->string('dealer_sales_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_send_logs');
    }
};
