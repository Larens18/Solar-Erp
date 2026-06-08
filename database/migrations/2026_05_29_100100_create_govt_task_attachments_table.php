<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Files uploaded against an "attachment" form field of a government site
 * task (e.g. several images under a "Project Structure" field). Grouped by
 * the form field key so each attachment field keeps its own set.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('govt_task_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_site_task_id')->constrained('govt_site_tasks')->cascadeOnDelete();
            $table->string('field_key');           // which attachment field it belongs to
            $table->string('original_name');
            $table->string('path');                // relative path on the 'public' disk
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();

            $table->index(['govt_site_task_id', 'field_key'], 'govt_task_attach_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('govt_task_attachments');
    }
};
