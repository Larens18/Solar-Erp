<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bom_master_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bom_master_id');
            $table->foreign('bom_master_id', 'bom_master_items_bom_fk')
                ->references('id')->on('bom_masters')
                ->cascadeOnDelete();

            // 'item' => ItemMaster, 'kit' => KitMaster. We avoid Laravel's
            // morph helpers here because the two reference tables are well
            // known and the values are validated in the controller.
            $table->enum('ref_type', ['item', 'kit']);
            $table->unsignedBigInteger('ref_id');
            $table->decimal('qty', 12, 2)->default(1);
            $table->string('remark')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['bom_master_id', 'sort_order'], 'bom_master_items_bom_sort_idx');
            $table->index(['ref_type', 'ref_id'], 'bom_master_items_ref_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bom_master_items');
    }
};
