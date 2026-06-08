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
        Schema::create('inward_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inward_id');
            $table->unsignedBigInteger('item_id');
            $table->string('item_name');
            $table->string('category');
            $table->string('brand')->nullable();
            $table->string('unit')->nullable();
            $table->string('hsn_code')->nullable();
            $table->decimal('purchase_price', 15, 2);
            $table->integer('qty');
            $table->decimal('total_amount', 15, 2);
            $table->longText('remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inward_items');
    }
};
