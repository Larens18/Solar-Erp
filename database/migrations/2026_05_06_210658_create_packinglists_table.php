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
        Schema::create('packinglists', function (Blueprint $table) {
            $table->id();
            $table->string('packing_number')->nullable();
            $table->string('so_id')->nullable();
            $table->string('so_item_id')->nullable();
            $table->string('type')->nullable();
            $table->string('ref_id')->nullable();
            $table->string('hsn_code')->nullable();
            $table->string('price')->nullable();
            $table->string('qty')->nullable();
            $table->string('unit')->nullable();
            $table->string('so_price')->nullable();
            $table->string('sub_total')->nullable();
            $table->string('gst_percent')->nullable();
            $table->string('total_amount')->nullable();
            $table->string('remarks_item')->nullable();
            $table->string('category_capacity')->nullable();
            $table->string('remarks')->nullable();
            $table->string('statr_date')->nullable();
            $table->string('end_date')->nullable();
            $table->string('user_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packinglists');
    }
};
