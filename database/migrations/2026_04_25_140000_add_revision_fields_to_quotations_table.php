<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id')->nullable()->after('total_kits');
            $table->unsignedTinyInteger('revision_no')->default(0)->after('parent_id');
            $table->unsignedTinyInteger('revision_count')->default(0)->after('revision_no');
        });

        // Add 'Revised' to the status enum
        DB::statement("ALTER TABLE quotations MODIFY COLUMN status ENUM('Pending','Approved','Rejected','Converted','Won','Revised') DEFAULT 'Pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE quotations MODIFY COLUMN status ENUM('Pending','Approved','Rejected','Converted') DEFAULT 'Pending'");

        Schema::table('quotations', function (Blueprint $table) {
            $table->dropColumn(['parent_id', 'revision_no', 'revision_count']);
        });
    }
};
