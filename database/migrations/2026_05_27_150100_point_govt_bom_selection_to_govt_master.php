<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Government BOM selections now reference the government BOM masters
 * (created later), not the shared retail bom_masters.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('govt_bom_selections', function (Blueprint $table) {
            $table->dropForeign(['bom_master_id']);
            $table->foreign('bom_master_id')->references('id')->on('govt_bom_masters')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('govt_bom_selections', function (Blueprint $table) {
            $table->dropForeign(['bom_master_id']);
            $table->foreign('bom_master_id')->references('id')->on('bom_masters')->nullOnDelete();
        });
    }
};
