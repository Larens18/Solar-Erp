<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_sales_order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('so_id');
            $table->unsignedBigInteger('quotation_item_id')->nullable();
            $table->string('type')->nullable();
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->string('hsn_code')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->integer('qty')->default(0);
            $table->string('unit')->nullable();
            $table->decimal('quote_price', 15, 2)->default(0);
            $table->decimal('sub_total', 15, 2)->default(0);
            $table->decimal('gst_percent', 5, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->longText('item_name')->nullable();
            $table->text('remarks_item')->nullable();
            $table->string('category_capacity')->nullable();
            $table->timestamps();

            $table->foreign('so_id')->references('id')->on('retail_sales_orders')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_sales_order_items');
    }
};
