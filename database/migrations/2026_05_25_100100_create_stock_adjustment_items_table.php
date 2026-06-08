<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_adjustment_items', function (Blueprint $table) {
            $table->id();

            // Relation
            $table->unsignedBigInteger('stock_adjustment_id');
            $table->unsignedBigInteger('item_id');

            // Adjustment Data
            $table->integer('qty')->default(0);
            $table->enum('adjustment_type', ['add', 'remove'])->default('add');
            $table->text('remark')->nullable();

            $table->timestamps();

            // Foreign Keys
            $table->foreign('stock_adjustment_id')->references('id')->on('stock_adjustments')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('item_masters')->onDelete('restrict');

            // Unique constraint - same item can't repeat
            $table->unique(['stock_adjustment_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustment_items');
    }
};
