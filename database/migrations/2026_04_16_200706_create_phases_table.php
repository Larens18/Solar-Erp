<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('phases', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();

            // Normal Enum implementation without external class dependency
            $table->enum('phase_type', ['Global', 'Project', 'Site'])->index();

            $table->enum('is_mandatory', ['Yes', 'No'])->default('No');
            $table->integer('sequence_order')->default(0);


            $table->text('description')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phases');
    }
};
