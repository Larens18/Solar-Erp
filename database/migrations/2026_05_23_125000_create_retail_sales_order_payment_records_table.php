<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_sales_order_payment_records', function (Blueprint $table) {

            $table->id();

            // Dealer
            $table->unsignedBigInteger('dealer_id')->nullable();
            $table->unsignedBigInteger('contact_id')->nullable();
            $table->unsignedBigInteger('sales_order_id')->nullable();
            // Payment Date
            $table->date('payment_date');

            // Main Remark
            $table->longText('remark')
                ->nullable();

            // Total Order Amount
            $table->decimal('total_amount', 15, 2)
                ->default(0);

            // Payment Amount
            $table->decimal('payment_amount', 15, 2)
                ->default(0);

            // Balance Amount
            $table->decimal('balance_amount', 15, 2)
                ->default(0);

            // Previous Paid Amount
            $table->decimal('previous_paid_amount', 15, 2)
                ->default(0);

            // Payment Mode
            $table->string('payment_mode')
                ->nullable();

            // Row Remark
            $table->longText('remark_item')
                ->nullable();

            $table->string('payment_number')->nullable();
            $table->string('user_id')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_sales_order_payment_records');
    }
};
