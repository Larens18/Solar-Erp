<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('retail_contacts')) {
            return;
        }

        if (Schema::hasColumn('retail_contacts', 'city') && !Schema::hasColumn('retail_contacts', 'district')) {
            Schema::table('retail_contacts', function (Blueprint $table) {
                $table->renameColumn('city', 'district');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('retail_contacts')) {
            return;
        }

        if (Schema::hasColumn('retail_contacts', 'district') && !Schema::hasColumn('retail_contacts', 'city')) {
            Schema::table('retail_contacts', function (Blueprint $table) {
                $table->renameColumn('district', 'city');
            });
        }
    }
};
