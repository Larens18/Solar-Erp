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
        Schema::create('kit_masters', function (Blueprint $table) {
            $table->id();
            $table->string('kit_name');
            $table->string('capacity');
            $table->text('description')->nullable();
            $table->string('hsn_code')->nullable();
            $table->decimal('purchase_price', 12, 2)->nullable();
            $table->decimal('selling_price', 12, 2)->nullable();
            $table->decimal('kit_price', 12, 2)->nullable();
            $table->integer('qty')->nullable();
            $table->integer('gst_percent')->nullable();
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->longText('remark')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kit_masters');
    }
};
