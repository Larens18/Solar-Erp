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
      Schema::create('sales_order_attachments', function (Blueprint $table) {
            $table->id();

            // Relation
            $table->unsignedBigInteger('so_id');

            // File Info
            $table->string('file_path'); // stored path
            $table->string('real_file_name')->nullable(); // original name (without extension)
            $table->text('remark')->nullable();

            $table->timestamps();

            // Foreign Key
            $table->foreign('so_id')
                  ->references('id')
                  ->on('sales_orders')
                  ->onDelete('cascade');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_orde_attachments');
    }
};
