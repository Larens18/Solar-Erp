<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A dispatch is now created as "Pending" (editable), then "Approved"
 * (stock checked + inventory reduced). It also carries its own custom
 * form data (the dispatch task can have extra editable fields).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Widen status: Pending (new, editable) → Approved (stock taken) / Cancelled.
        DB::statement("ALTER TABLE retail_dispatches MODIFY status VARCHAR(20) NOT NULL DEFAULT 'Pending'");
        DB::table('retail_dispatches')->where('status', 'Dispatched')->update(['status' => 'Approved']);

        Schema::table('retail_dispatches', function (Blueprint $table) {
            $table->json('data')->nullable()->after('notes');
            $table->timestamp('approved_at')->nullable()->after('data');
            $table->unsignedBigInteger('approved_by')->nullable()->after('approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('retail_dispatches', function (Blueprint $table) {
            $table->dropColumn(['data', 'approved_at', 'approved_by']);
        });

        DB::table('retail_dispatches')->where('status', 'Approved')->update(['status' => 'Dispatched']);
        DB::statement("ALTER TABLE retail_dispatches MODIFY status ENUM('Dispatched','Cancelled') NOT NULL DEFAULT 'Dispatched'");
    }
};
