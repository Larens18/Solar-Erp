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
        Schema::create('dispatches', function (Blueprint $table) {
            $table->id();
            $table->string('dispatch_number');
            $table->unsignedBigInteger('dealer_bom_id');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('sale_order_id');
            $table->date('dispatch_date');
            $table->string('vehicle_number');

            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            $table->string('lr_docket_number')->nullable();
            $table->date('expected_delivery_date')->nullable();
            $table->unsignedBigInteger('dispatched_by')->nullable();
            $table->longText('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispatches');
    }
};
