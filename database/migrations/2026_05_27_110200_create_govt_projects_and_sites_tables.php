<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A government project holds many sites (each site = one project instance
 * with its own phases/tasks/BOM/dispatch). Sites are categorised by
 * district (→ state). All sites of a project follow the project's chosen
 * template.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('govt_projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->longText('description')->nullable();
            $table->foreignId('govt_project_template_id')
                ->constrained('govt_project_templates');
            $table->enum('status', ['Confirmed', 'In Progress', 'Completed', 'On Hold', 'Cancelled'])
                ->default('Confirmed');
            $table->date('estimated_start_date')->nullable();
            $table->date('estimated_end_date')->nullable();
            $table->date('actual_start_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->longText('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('govt_sites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_project_id')
                ->constrained('govt_projects')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('district_id');
            $table->foreign('district_id')->references('id')->on('districts');

            $table->string('name');
            $table->string('site_code')->nullable();
            $table->string('address')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_phone')->nullable();
            $table->enum('status', ['Pending', 'In Progress', 'Completed', 'On Hold', 'Cancelled'])
                ->default('Pending');

            $table->unsignedBigInteger('assigned_employee_id')->nullable();
            $table->unsignedBigInteger('assigned_contractor_id')->nullable();
            $table->foreign('assigned_employee_id')->references('id')->on('employees')->nullOnDelete();
            $table->foreign('assigned_contractor_id')->references('id')->on('contractors')->nullOnDelete();

            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->longText('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['govt_project_id', 'district_id'], 'govt_sites_proj_dist_idx');
        });

        Schema::create('govt_site_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_site_id')
                ->constrained('govt_sites')
                ->cascadeOnDelete();
            $table->foreignId('govt_phase_master_id')
                ->constrained('govt_phase_masters');
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('status', ['Pending', 'In Progress', 'Completed', 'On Hold'])->default('Pending');

            $table->unsignedBigInteger('assigned_employee_id')->nullable();
            $table->unsignedBigInteger('assigned_contractor_id')->nullable();
            $table->foreign('assigned_employee_id')->references('id')->on('employees')->nullOnDelete();
            $table->foreign('assigned_contractor_id')->references('id')->on('contractors')->nullOnDelete();

            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->longText('remarks')->nullable();
            $table->longText('running_remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('govt_site_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_site_phase_id')
                ->constrained('govt_site_phases')
                ->cascadeOnDelete();
            $table->foreignId('govt_task_master_id')
                ->constrained('govt_task_masters');
            $table->boolean('is_bom')->default(false);
            $table->boolean('is_dispatch')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->enum('status', ['Pending', 'In Progress', 'Completed', 'Skipped'])->default('Pending');

            $table->unsignedBigInteger('assigned_employee_id')->nullable();
            $table->unsignedBigInteger('assigned_contractor_id')->nullable();
            $table->foreign('assigned_employee_id')->references('id')->on('employees')->nullOnDelete();
            $table->foreign('assigned_contractor_id')->references('id')->on('contractors')->nullOnDelete();

            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->longText('remarks')->nullable();
            $table->longText('running_remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('govt_site_tasks');
        Schema::dropIfExists('govt_site_phases');
        Schema::dropIfExists('govt_sites');
        Schema::dropIfExists('govt_projects');
    }
};
