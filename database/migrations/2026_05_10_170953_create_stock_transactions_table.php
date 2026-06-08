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
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();

            $table->string('transaction_no')->nullable();

            $table->date('transaction_date');

            $table->foreignId('item_id')
                ->constrained('item_masters')
                ->onDelete('cascade');

            // opening_stock / purchase / sale / adjustment / convert_to_kit
            $table->string('item_name');
            $table->string('brand')->nullable();
            $table->string('stock_id')->nullable();
            $table->string('transaction_type');

            $table->decimal('qty', 15, 2)->default(0);

            $table->decimal('before_stock', 15, 2)->default(0);

            $table->decimal('after_stock', 15, 2)->default(0);

            $table->decimal('purchase_price', 15, 2)->nullable();
            $table->decimal('total_purchase_price', 15, 2)->nullable();

            $table->decimal('selling_price', 15, 2)->nullable();
            $table->decimal('total_selling_price', 15, 2)->nullable();

            $table->foreignId('created_by')->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('operation')->nullable();

            $table->longText('remarks')->nullable();
            $table->string('inward_id')->nullable();
            $table->string('inward_item_id')->nullable();
            $table->string('dispatch_id')->nullable();
            $table->string('dispatch_item_id')->nullable();
            $table->softDeletes();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
