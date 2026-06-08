<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_sales_order_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('so_id');
            $table->string('file_path')->nullable();
            $table->string('real_file_name')->nullable();
            $table->text('remark')->nullable();
            $table->timestamps();

            $table->foreign('so_id')->references('id')->on('retail_sales_orders')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_sales_order_attachments');
    }
};
