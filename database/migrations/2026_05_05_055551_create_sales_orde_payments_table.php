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
       Schema::create('sales_order_payments', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('so_id'); // sales_order id (foreign key)

        $table->string('payment_type'); // advance, after_pi, before_dispatch
        $table->decimal('percentage', 5, 2); // 100.00 max
        $table->text('remark')->nullable();

        $table->timestamps();

        // Foreign key
        $table->foreign('so_id')->references('id')->on('sales_orders')->onDelete('cascade');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_orde_payments');
    }
};
