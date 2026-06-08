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
        Schema::create('dealer_sales_order_payments', function (Blueprint $table) {

            $table->id();

            // Dealer
            $table->foreignId('dealer_id')
                ->constrained('dealers')
                ->cascadeOnDelete();

            // Sales Order
            $table->foreignId('sales_order_id')
                ->constrained('sales_orders')
                ->cascadeOnDelete();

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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dealer_sales_order_payments');
    }
};
