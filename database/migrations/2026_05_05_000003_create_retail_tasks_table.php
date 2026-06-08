<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('retail_phase_id')
                ->constrained('retail_phases')
                ->cascadeOnDelete();
            $table->foreignId('retail_task_master_id')
                ->constrained('retail_task_masters')
                ->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['retail_phase_id', 'retail_task_master_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_tasks');
    }
};
