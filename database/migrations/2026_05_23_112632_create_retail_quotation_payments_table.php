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
        Schema::create('retail_quotation_payments', function (Blueprint $table) {
            $table->id();

            // Without foreign key
            $table->unsignedBigInteger('retail_quotation_id')->nullable();

            $table->string('payment_type'); // advance, after_pi
            $table->decimal('percentage', 5, 2);
            $table->longText('remark')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retail_quotation_payments');
    }
};