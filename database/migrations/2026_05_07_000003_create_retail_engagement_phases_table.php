<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_engagement_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('retail_engagement_id')
                ->constrained('retail_engagements')
                ->cascadeOnDelete();
            $table->foreignId('retail_phase_master_id')
                ->constrained('retail_phase_masters')
                ->restrictOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('status', ['Pending', 'In Progress', 'Completed', 'On Hold'])
                ->default('Pending');
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->text('remarks')->nullable();
            $table->text('running_remarks')->nullable();
            $table->timestamps();

            $table->index(['retail_engagement_id', 'sort_order'], 'ret_eng_phases_eng_sort_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_engagement_phases');
    }
};
