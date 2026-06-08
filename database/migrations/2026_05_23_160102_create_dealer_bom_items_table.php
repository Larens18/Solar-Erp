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
        Schema::create('dealer_bom_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dealer_bom_id')->constrained('dealer_boms')->onDelete('cascade');
            $table->foreignId('sales_order_item_id')->nullable()->constrained('sales_order_items');
            $table->string('item_type'); // 'Item' or 'Kit'
            $table->unsignedBigInteger('item_id')->nullable();
            $table->unsignedBigInteger('kit_id')->nullable();
            $table->string('item_name');
            $table->string('kit_name')->nullable(); // 'Item' or 'Kit'
            $table->integer('qty')->default(0);
            $table->integer('rem_qty')->default(0);
            $table->integer('dispatched_qty')->default(0);
            $table->string('source')->nullable();
            $table->text('remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dealer_bom_items');
    }
};
