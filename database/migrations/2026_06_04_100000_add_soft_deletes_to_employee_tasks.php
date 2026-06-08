<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Employee tasks are now soft-deleted so deleted tasks remain visible, and
 * each deletion records who deleted it and why.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_tasks', function (Blueprint $table) {
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable()->after('deleted_at');
            $table->text('deletion_remark')->nullable()->after('deleted_by');
        });
    }

    public function down(): void
    {
        Schema::table('employee_tasks', function (Blueprint $table) {
            $table->dropColumn(['deleted_at', 'deleted_by', 'deletion_remark']);
        });
    }
};
