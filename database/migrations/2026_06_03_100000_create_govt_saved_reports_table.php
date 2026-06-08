<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * User-saved report-builder configurations, so a report survives a page refresh
 * and can be reopened with one click. Prebuilt reports live in code; these are
 * the "custom" ones, scoped to a project.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('govt_saved_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_project_id')->constrained('govt_projects')->cascadeOnDelete();
            $table->string('name');
            $table->json('config');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index('govt_project_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('govt_saved_reports');
    }
};
