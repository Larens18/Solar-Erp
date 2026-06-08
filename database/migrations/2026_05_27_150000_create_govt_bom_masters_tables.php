<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Government BOM masters — predefined bills of materials for government
 * project templates. Separate from retail (no mixing); items reference the
 * shared item/kit inventory.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('govt_bom_masters', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->index('status');
        });

        Schema::create('govt_bom_master_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('govt_bom_master_id')->constrained('govt_bom_masters')->cascadeOnDelete();
            $table->enum('ref_type', ['item', 'kit']);
            $table->unsignedBigInteger('ref_id');
            $table->unsignedBigInteger('source_kit_id')->nullable();
            $table->string('source_path')->nullable();
            $table->decimal('qty', 12, 2)->default(1);
            $table->string('remark')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['govt_bom_master_id', 'sort_order'], 'govt_bom_master_items_sort_idx');
            $table->index(['ref_type', 'ref_id'], 'govt_bom_master_items_ref_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('govt_bom_master_items');
        Schema::dropIfExists('govt_bom_masters');
    }
};
