<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Links an employee task back to the retail engagement task it was
 * auto-created from (when a retail task is assigned to a task-enabled
 * employee). Lets us avoid duplicates and keep the two in sync.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('retail_engagement_task_id')->nullable()->after('employee_id');

            $table->foreign('retail_engagement_task_id')
                ->references('id')->on('retail_engagement_tasks')
                ->nullOnDelete();

            $table->index('retail_engagement_task_id', 'emp_tasks_retail_task_idx');
        });
    }

    public function down(): void
    {
        Schema::table('employee_tasks', function (Blueprint $table) {
            $table->dropForeign('employee_tasks_retail_engagement_task_id_foreign');
            $table->dropIndex('emp_tasks_retail_task_idx');
            $table->dropColumn('retail_engagement_task_id');
        });
    }
};
