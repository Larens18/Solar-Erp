<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Government sites get block / village / habitation fields (site_code is
 * relabelled "Site ID" and made unique per project at the app level).
 * Phase/Task masters get a user-defined `statuses` list, so the site phase
 * and task status columns widen from enum to varchar to hold custom values.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('govt_sites', function (Blueprint $table) {
            $table->string('block')->nullable()->after('site_code');
            $table->string('village')->nullable()->after('block');
            $table->string('habitation')->nullable()->after('village');
        });

        Schema::table('govt_phase_masters', function (Blueprint $table) {
            $table->json('statuses')->nullable()->after('status');
        });
        Schema::table('govt_task_masters', function (Blueprint $table) {
            $table->json('statuses')->nullable()->after('status');
        });

        // Allow custom (master-defined) status values on site phases / tasks.
        DB::statement("ALTER TABLE govt_site_phases MODIFY status VARCHAR(50) NOT NULL DEFAULT 'Pending'");
        DB::statement("ALTER TABLE govt_site_tasks  MODIFY status VARCHAR(50) NOT NULL DEFAULT 'Pending'");
    }

    public function down(): void
    {
        Schema::table('govt_sites', function (Blueprint $table) {
            $table->dropColumn(['block', 'village', 'habitation']);
        });
        Schema::table('govt_phase_masters', fn (Blueprint $t) => $t->dropColumn('statuses'));
        Schema::table('govt_task_masters', fn (Blueprint $t) => $t->dropColumn('statuses'));

        DB::statement("ALTER TABLE govt_site_phases MODIFY status ENUM('Pending','In Progress','Completed','On Hold') NOT NULL DEFAULT 'Pending'");
        DB::statement("ALTER TABLE govt_site_tasks  MODIFY status ENUM('Pending','In Progress','Completed','Skipped') NOT NULL DEFAULT 'Pending'");
    }
};
