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
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_id')->nullable();
            $table->string('item_name');
            $table->string('item_category')->nullable();
            $table->string('brand')->nullable();
            $table->string('unit')->nullable();
            $table->string('qty')->nullable();
            $table->string('hsn_code')->nullable();
            $table->decimal('gst', 10, 2)->nullable();
            $table->date('stock_entry_date')->nullable();
            $table->decimal('opening_stock_qty', 15, 2)->default(0);
            $table->decimal('available_stock', 15, 2)->default(0);
            $table->decimal('purchase_price', 15, 2)->default(0);
            $table->decimal('total_purchase_price', 15, 2)->nullable();
            $table->decimal('total_selling_price', 15, 2)->nullable();
            $table->decimal('selling_price', 15, 2)->default(0);
            $table->longText('remarks')->nullable();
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
        Schema::dropIfExists('stocks');
    }
};
