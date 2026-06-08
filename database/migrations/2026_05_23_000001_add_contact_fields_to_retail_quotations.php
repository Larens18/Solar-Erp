<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('retail_quotations', function (Blueprint $table) {
            if (!Schema::hasColumn('retail_quotations', 'contact_id')) {
                $table->unsignedBigInteger('contact_id')->nullable()->after('dealer_id');
            }
            if (!Schema::hasColumn('retail_quotations', 'contact_name')) {
                $table->string('contact_name')->nullable()->after('contact_id');
            }

            // Add foreign key
            if (!Schema::hasColumn('retail_quotations', 'contact_id')) {
                return;
            }

            try {
                $table->foreign('contact_id')->references('id')->on('retail_contacts')->onDelete('set null');
            } catch (\Exception $e) {
                // Foreign key might already exist
            }
        });
    }

    public function down(): void
    {
        Schema::table('retail_quotations', function (Blueprint $table) {
            if (Schema::hasColumn('retail_quotations', 'contact_id')) {
                $table->dropForeign(['contact_id']);
                $table->dropColumn(['contact_id', 'contact_name']);
            }
        });
    }
};
