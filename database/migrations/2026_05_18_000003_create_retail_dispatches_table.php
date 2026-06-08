<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A dispatch is one (possibly partial) shipment recorded against the
 * project's selected BOM, via the engagement's designated dispatch task.
 * Many dispatches can exist per engagement until the BOM is fully shipped.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_dispatches', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('retail_engagement_id');
            $table->foreign('retail_engagement_id', 'rdisp_engagement_fk')
                ->references('id')->on('retail_engagements')
                ->cascadeOnDelete();

            // The engagement task flagged is_dispatch — the dispatch was filed here.
            $table->unsignedBigInteger('retail_engagement_task_id');
            $table->foreign('retail_engagement_task_id', 'rdisp_task_fk')
                ->references('id')->on('retail_engagement_tasks')
                ->cascadeOnDelete();

            // Per-engagement running number (Dispatch #1, #2, …).
            $table->unsignedInteger('dispatch_no')->default(1);
            $table->date('dispatched_at')->nullable();
            $table->enum('status', ['Dispatched', 'Cancelled'])->default('Dispatched');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['retail_engagement_id', 'dispatch_no'], 'rdisp_eng_no_idx');
        });

        Schema::create('retail_dispatch_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('retail_dispatch_id');
            $table->foreign('retail_dispatch_id', 'rdisp_items_disp_fk')
                ->references('id')->on('retail_dispatches')
                ->cascadeOnDelete();

            // Always 'item' in practice (kits are dismantled) but kept for parity.
            $table->enum('ref_type', ['item', 'kit'])->default('item');
            $table->unsignedBigInteger('ref_id');
            $table->unsignedBigInteger('source_kit_id')->nullable();
            $table->string('source_path')->nullable();
            $table->decimal('qty', 12, 2)->default(0);
            $table->string('remark')->nullable();
            $table->timestamps();

            $table->index(['retail_dispatch_id'], 'rdisp_items_disp_idx');
            $table->index(['ref_type', 'ref_id'], 'rdisp_items_ref_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_dispatch_items');
        Schema::dropIfExists('retail_dispatches');
    }
};
