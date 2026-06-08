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
        Schema::create('item_stores', function (Blueprint $table) {
            $table->id();

            $table->string('item_id')->nullable();
            $table->string('item_name')->nullable();
            $table->string('brand')->nullable();
            $table->string('category')->nullable();

            $table->string('unit')->nullable();

            $table->string('hsn')->nullable();

            $table->decimal('available_qty', 15, 2)->default(0);

            $table->decimal('purchase_value', 15, 2)->default(0);

            $table->decimal('total_purchase_price', 15, 2)->nullable();
            $table->decimal('total_selling_price', 15, 2)->nullable();
            $table->decimal('selling_value', 15, 2)->default(0);
            $table->string('inward_id')->nullable();
            $table->string('inward_item_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_stores');
    }
};
