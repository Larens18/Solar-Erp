<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A project template can define a dynamic "Add Site" form (the same builder as
 * task forms, minus the BOM field). Its schema lives on the template; the values
 * captured when a site is added live on the site.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('govt_project_templates', function (Blueprint $table) {
            $table->json('site_form')->nullable()->after('description');
        });
        Schema::table('govt_sites', function (Blueprint $table) {
            $table->json('form_data')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('govt_project_templates', fn (Blueprint $t) => $t->dropColumn('site_form'));
        Schema::table('govt_sites', fn (Blueprint $t) => $t->dropColumn('form_data'));
    }
};
