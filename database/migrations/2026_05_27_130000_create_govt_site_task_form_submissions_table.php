<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One filled form per government site task (the task master's dynamic form
 * schema, captured when the task runs on a specific site).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('govt_site_task_form_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_site_task_id')
                ->constrained('govt_site_tasks')
                ->cascadeOnDelete();
            $table->json('data')->nullable();
            $table->unsignedBigInteger('submitted_by')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->unique('govt_site_task_id', 'govt_site_task_submission_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('govt_site_task_form_submissions');
    }
};
