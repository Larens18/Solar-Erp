<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One BOM selection per engagement task. Stores the actual BOM picked
     * for a project — optionally seeded from a BOM master template, then
     * edited (add/remove items) or built completely from scratch.
     */
    public function up(): void
    {
        Schema::create('bom_selections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('retail_engagement_task_id');
            $table->foreign('retail_engagement_task_id', 'bom_sel_task_fk')
                ->references('id')->on('retail_engagement_tasks')
                ->cascadeOnDelete();
            $table->unique('retail_engagement_task_id', 'bom_sel_task_uniq');

            // Nullable: the user may build a BOM from scratch without a template.
            $table->unsignedBigInteger('bom_master_id')->nullable();
            $table->foreign('bom_master_id', 'bom_sel_master_fk')
                ->references('id')->on('bom_masters')
                ->nullOnDelete();

            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bom_selections');
    }
};
