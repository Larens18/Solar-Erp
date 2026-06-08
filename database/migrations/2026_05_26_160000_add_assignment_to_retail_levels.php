<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Optional Employee / Contractor assignment for every retail work level
 * (project / phase / task). Each level keeps a denormalized pointer to its
 * CURRENT employee + contractor (for quick display), while every change is
 * logged in retail_assignment_logs so we can show who was assigned to whom,
 * when, and for how long.
 */
return new class extends Migration
{
    private array $levelTables = [
        'retail_engagements',
        'retail_engagement_phases',
        'retail_engagement_tasks',
    ];

    public function up(): void
    {
        foreach ($this->levelTables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->unsignedBigInteger('assigned_employee_id')->nullable()->after('status');
                $table->unsignedBigInteger('assigned_contractor_id')->nullable()->after('assigned_employee_id');

                $table->foreign('assigned_employee_id')
                    ->references('id')->on('employees')->nullOnDelete();
                $table->foreign('assigned_contractor_id')
                    ->references('id')->on('contractors')->nullOnDelete();
            });
        }

        Schema::create('retail_assignment_logs', function (Blueprint $table) {
            $table->id();

            // The work level being assigned (engagement / phase / task) — stored
            // polymorphically so a single table covers all three.
            $table->string('assignable_type');
            $table->unsignedBigInteger('assignable_id');

            // 'employee' or 'contractor'.
            $table->string('assignee_kind', 20);

            // Null assignee_id = an "unassigned" marker.
            $table->unsignedBigInteger('assignee_id')->nullable();
            $table->unsignedBigInteger('previous_assignee_id')->nullable();

            // 'assigned' | 'reassigned' | 'unassigned'.
            $table->string('action', 20);

            $table->unsignedBigInteger('assigned_by')->nullable();
            $table->timestamp('assigned_at')->nullable();
            // Set when this assignment period ends (reassigned / unassigned).
            // Null = still the current assignment. Duration = released_at - assigned_at.
            $table->timestamp('released_at')->nullable();

            $table->timestamps();

            $table->index(['assignable_type', 'assignable_id'], 'ral_assignable_idx');
            $table->index(['assignable_type', 'assignable_id', 'assignee_kind', 'released_at'], 'ral_open_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_assignment_logs');

        foreach ($this->levelTables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->dropForeign($tableName . '_assigned_employee_id_foreign');
                $table->dropForeign($tableName . '_assigned_contractor_id_foreign');
                $table->dropColumn(['assigned_employee_id', 'assigned_contractor_id']);
            });
        }
    }
};
