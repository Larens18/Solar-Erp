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
        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->id();

            // Relation
            $table->unsignedBigInteger('so_id');
            $table->unsignedBigInteger('quotation_item_id')->nullable();

            // Item Info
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

            // Foreign Keys
            $table->foreign('so_id')->references('id')->on('sales_orders')->onDelete('cascade');
            $table->foreign('quotation_item_id')->references('id')->on('quotation_items')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_order_items');
    }
};
