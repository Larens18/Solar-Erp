<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bom_selection_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bom_selection_id');
            $table->foreign('bom_selection_id', 'bom_sel_items_sel_fk')
                ->references('id')->on('bom_selections')
                ->cascadeOnDelete();

            $table->enum('ref_type', ['item', 'kit']);
            $table->unsignedBigInteger('ref_id');
            $table->decimal('qty', 12, 2)->default(1);
            $table->string('remark')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['bom_selection_id', 'sort_order'], 'bom_sel_items_sel_sort_idx');
            $table->index(['ref_type', 'ref_id'], 'bom_sel_items_ref_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bom_selection_items');
    }
};
