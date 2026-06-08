<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-site BOM selection (captured on the site's BOM task) and dispatches
 * (recorded on the site's Dispatch task, against that BOM). Mirrors the
 * retail structures; uses the shared item inventory for stock.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('govt_bom_selections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_site_task_id')->constrained('govt_site_tasks')->cascadeOnDelete();
            $table->unsignedBigInteger('bom_master_id')->nullable();
            $table->foreign('bom_master_id')->references('id')->on('bom_masters')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique('govt_site_task_id', 'govt_bom_selection_task_unique');
        });

        Schema::create('govt_bom_selection_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_bom_selection_id')->constrained('govt_bom_selections')->cascadeOnDelete();
            $table->enum('ref_type', ['item', 'kit'])->default('item');
            $table->unsignedBigInteger('ref_id');
            $table->unsignedBigInteger('source_kit_id')->nullable();
            $table->string('source_path')->nullable();
            $table->decimal('qty', 12, 2)->default(0);
            $table->string('remark')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('govt_bom_selection_id', 'govt_bom_sel_items_idx');
        });

        Schema::create('govt_dispatches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_site_id')->constrained('govt_sites')->cascadeOnDelete();
            $table->foreignId('govt_site_task_id')->constrained('govt_site_tasks')->cascadeOnDelete();
            $table->unsignedInteger('dispatch_no')->default(1);
            $table->date('dispatched_at')->nullable();
            $table->string('status', 20)->default('Pending'); // Pending | Approved | Cancelled
            $table->text('notes')->nullable();
            $table->json('data')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['govt_site_id', 'dispatch_no'], 'govt_disp_site_no_idx');
        });

        Schema::create('govt_dispatch_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_dispatch_id')->constrained('govt_dispatches')->cascadeOnDelete();
            $table->enum('ref_type', ['item', 'kit'])->default('item');
            $table->unsignedBigInteger('ref_id');
            $table->unsignedBigInteger('source_kit_id')->nullable();
            $table->string('source_path')->nullable();
            $table->decimal('qty', 12, 2)->default(0);
            $table->string('remark')->nullable();
            $table->timestamps();

            $table->index('govt_dispatch_id', 'govt_disp_items_idx');
            $table->index(['ref_type', 'ref_id'], 'govt_disp_items_ref_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('govt_dispatch_items');
        Schema::dropIfExists('govt_dispatches');
        Schema::dropIfExists('govt_bom_selection_items');
        Schema::dropIfExists('govt_bom_selections');
    }
};
