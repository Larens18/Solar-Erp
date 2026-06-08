<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('retail_quotations', function (Blueprint $table) {
            if (Schema::hasColumn('retail_quotations', 'dealer_id')) {
                $table->dropColumn('dealer_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('retail_quotations', function (Blueprint $table) {
            if (!Schema::hasColumn('retail_quotations', 'dealer_id')) {
                $table->unsignedBigInteger('dealer_id')->nullable()->after('quotation_date');
            }
        });
    }
};
