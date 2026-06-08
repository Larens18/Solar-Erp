<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_engagement_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('retail_engagement_phase_id')
                ->constrained('retail_engagement_phases')
                ->cascadeOnDelete();
            $table->foreignId('retail_task_master_id')
                ->constrained('retail_task_masters')
                ->restrictOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('status', ['Pending', 'In Progress', 'Completed', 'Skipped'])
                ->default('Pending');
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->text('remarks')->nullable();
            $table->text('running_remarks')->nullable();
            $table->timestamps();

            $table->index(['retail_engagement_phase_id', 'sort_order'], 'ret_eng_tasks_phase_sort_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_engagement_tasks');
    }
};
