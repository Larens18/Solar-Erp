<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Marks the single "BOM creation" task per project template (and its
 * engagement). The BOM task has a fixed BOM builder form; the dispatch
 * task pulls its pick-list from this task's saved BOM selection.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('retail_tasks', function (Blueprint $table) {
            $table->boolean('is_bom')->default(false)->after('is_dispatch');
        });

        Schema::table('retail_engagement_tasks', function (Blueprint $table) {
            $table->boolean('is_bom')->default(false)->after('is_dispatch');
        });
    }

    public function down(): void
    {
        Schema::table('retail_tasks', function (Blueprint $table) {
            $table->dropColumn('is_bom');
        });

        Schema::table('retail_engagement_tasks', function (Blueprint $table) {
            $table->dropColumn('is_bom');
        });
    }
};
