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
        Schema::create('retail_quotation_items', function (Blueprint $table) {
            $table->id();

                $table->unsignedBigInteger('quotation_id');
            $table->string('type', 20)->nullable();
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->string('hsn_code', 200)->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('qty', 10, 2)->default(1);
            $table->string('unit', 50)->nullable();
            $table->decimal('quote_price', 12, 2)->default(0);
            $table->decimal('sub_total', 12, 2)->default(0);
            $table->decimal('gst_percent', 5, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->longText('remarks_item')->nullable();
            $table->longText('category_capacity')->nullable();
            $table->longText('item_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retail_quotation_items');
    }
};
