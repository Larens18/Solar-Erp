<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Government project masters — a fully separate library from retail.
 * Phase masters hold task masters (each task master may carry a dynamic
 * form). Templates are then assembled from these.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('govt_phase_masters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('govt_task_masters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_phase_master_id')
                ->constrained('govt_phase_masters')
                ->cascadeOnDelete();
            $table->string('name');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['govt_phase_master_id', 'name']);
        });

        Schema::create('govt_task_master_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_task_master_id')
                ->constrained('govt_task_masters')
                ->cascadeOnDelete();
            $table->json('schema')->comment('Array of field definitions');
            $table->timestamps();

            $table->unique('govt_task_master_id', 'govt_task_master_form_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('govt_task_master_forms');
        Schema::dropIfExists('govt_task_masters');
        Schema::dropIfExists('govt_phase_masters');
    }
};
