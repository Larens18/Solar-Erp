<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('retail_project_id')
                ->constrained('retail_projects')
                ->cascadeOnDelete();
            $table->foreignId('retail_phase_master_id')
                ->constrained('retail_phase_masters')
                ->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['retail_project_id', 'retail_phase_master_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_phases');
    }
};
