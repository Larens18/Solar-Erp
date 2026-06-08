<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_task_masters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('retail_phase_master_id')
                ->constrained('retail_phase_masters')
                ->cascadeOnDelete();
            $table->string('name');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['retail_phase_master_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_task_masters');
    }
};
