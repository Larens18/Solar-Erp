<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Marks exactly one task per project template (and its spawned engagement)
 * as the "dispatch task". The dispatch task is where partial dispatches are
 * recorded against the project's selected BOM.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('retail_tasks', function (Blueprint $table) {
            $table->boolean('is_dispatch')->default(false)->after('retail_task_master_id');
        });

        Schema::table('retail_engagement_tasks', function (Blueprint $table) {
            $table->boolean('is_dispatch')->default(false)->after('retail_task_master_id');
        });
    }

    public function down(): void
    {
        Schema::table('retail_tasks', function (Blueprint $table) {
            $table->dropColumn('is_dispatch');
        });

        Schema::table('retail_engagement_tasks', function (Blueprint $table) {
            $table->dropColumn('is_dispatch');
        });
    }
};
