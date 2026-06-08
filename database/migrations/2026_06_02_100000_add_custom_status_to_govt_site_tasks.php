<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tasks now carry BOTH a static lifecycle status (Pending / In Progress /
 * Completed / On Hold / Skipped, in `status`) AND an optional custom status
 * (defined on the task master, in the new `custom_status`).
 *
 * Existing data: for tasks whose master defines custom statuses, the current
 * `status` actually holds a custom value — move it to `custom_status` and reset
 * the static `status` to 'Pending'. Tasks of masters without custom statuses
 * already hold a static value, so they're left untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('govt_site_tasks', function (Blueprint $table) {
            $table->string('custom_status', 50)->nullable()->after('status');
        });

        // Task masters that define custom statuses (non-empty JSON array).
        $customMasterIds = DB::table('govt_task_masters')
            ->whereNotNull('statuses')
            ->where('statuses', '!=', '[]')
            ->where('statuses', '!=', '')
            ->pluck('id');

        if ($customMasterIds->isNotEmpty()) {
            DB::table('govt_site_tasks')
                ->whereIn('govt_task_master_id', $customMasterIds)
                ->update([
                    'custom_status' => DB::raw('`status`'),
                    'status'        => 'Pending',
                ]);
        }
    }

    public function down(): void
    {
        // Best-effort restore: fold the custom status back into `status`.
        DB::table('govt_site_tasks')
            ->whereNotNull('custom_status')
            ->update(['status' => DB::raw('`custom_status`')]);

        Schema::table('govt_site_tasks', function (Blueprint $table) {
            $table->dropColumn('custom_status');
        });
    }
};
