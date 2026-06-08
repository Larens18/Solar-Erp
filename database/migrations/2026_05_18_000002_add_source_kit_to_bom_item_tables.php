<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * When a Kit is added to a BOM it is now dismantled into its constituent
 * items on save. These columns remember which kit a row was expanded from
 * (and the nested kit path) so the UI can still show the kit grouping.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['bom_master_items', 'bom_selection_items'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->unsignedBigInteger('source_kit_id')->nullable()->after('ref_id');
                $table->string('source_path')->nullable()->after('source_kit_id');
            });
        }
    }

    public function down(): void
    {
        foreach (['bom_master_items', 'bom_selection_items'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['source_kit_id', 'source_path']);
            });
        }
    }
};
