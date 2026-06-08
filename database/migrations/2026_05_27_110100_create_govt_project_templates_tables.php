<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Government project templates ("project master"): a reusable set of phases
 * and tasks that every site of a project is instantiated from. Exactly one
 * task is the BOM task and exactly one the Dispatch task (like retail).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('govt_project_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->longText('description')->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('govt_template_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_project_template_id')
                ->constrained('govt_project_templates')
                ->cascadeOnDelete();
            $table->foreignId('govt_phase_master_id')
                ->constrained('govt_phase_masters');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['govt_project_template_id', 'govt_phase_master_id'], 'govt_tpl_phase_unique');
        });

        Schema::create('govt_template_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_template_phase_id')
                ->constrained('govt_template_phases')
                ->cascadeOnDelete();
            $table->foreignId('govt_task_master_id')
                ->constrained('govt_task_masters');
            $table->boolean('is_bom')->default(false);
            $table->boolean('is_dispatch')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['govt_template_phase_id', 'govt_task_master_id'], 'govt_tpl_task_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('govt_template_tasks');
        Schema::dropIfExists('govt_template_phases');
        Schema::dropIfExists('govt_project_templates');
    }
};
