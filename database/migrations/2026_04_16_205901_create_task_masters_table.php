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
        Schema::create('task_masters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('project_type_id')->nullable();
            $table->unsignedBigInteger('project_name_id')->nullable();
            $table->unsignedBigInteger('phase_id')->nullable();
            $table->string('task_type')->nullable(); // Global / Project / Site
            $table->text('remark')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_masters');
    }
};
