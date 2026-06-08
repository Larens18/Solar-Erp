<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kit_items', function (Blueprint $table) {
            // A kit_items row is now either an item row OR a sub-kit row.
            // Item-only columns become nullable so sub-kit rows can omit them.
            $table->unsignedBigInteger('item_id')->nullable()->change();
            $table->unsignedBigInteger('category_id')->nullable()->change();
            $table->unsignedBigInteger('brand_id')->nullable()->change();
            $table->unsignedBigInteger('unit_id')->nullable()->change();

            // When set, this row is a nested kit (kit-inside-kit).
            $table->unsignedBigInteger('child_kit_id')->nullable()->after('item_id');
        });
    }

    public function down(): void
    {
        Schema::table('kit_items', function (Blueprint $table) {
            $table->dropColumn('child_kit_id');
        });
    }
};
