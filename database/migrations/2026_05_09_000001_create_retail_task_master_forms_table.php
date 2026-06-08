<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_task_master_forms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('retail_task_master_id')->unique();
            $table->foreign('retail_task_master_id', 'ret_task_master_form_task_fk')
                ->references('id')->on('retail_task_masters')
                ->cascadeOnDelete();
            $table->json('schema')->comment('Array of field definitions');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_task_master_forms');
    }
};
