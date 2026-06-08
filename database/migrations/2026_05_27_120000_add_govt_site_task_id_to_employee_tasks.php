<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Links an employee task back to the government site task it was
 * auto-created from (parallel to retail_engagement_task_id).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('govt_site_task_id')->nullable()->after('retail_engagement_task_id');

            $table->foreign('govt_site_task_id')
                ->references('id')->on('govt_site_tasks')
                ->nullOnDelete();

            $table->index('govt_site_task_id', 'emp_tasks_govt_task_idx');
        });
    }

    public function down(): void
    {
        Schema::table('employee_tasks', function (Blueprint $table) {
            $table->dropForeign('employee_tasks_govt_site_task_id_foreign');
            $table->dropIndex('emp_tasks_govt_task_idx');
            $table->dropColumn('govt_site_task_id');
        });
    }
};
