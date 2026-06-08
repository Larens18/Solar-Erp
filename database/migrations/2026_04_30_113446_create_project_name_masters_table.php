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
        Schema::create('project_name_masters', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('project_name_code')->nullable();
            $table->unsignedBigInteger('scheme_id')->nullable();
            $table->string('scheme_name')->nullable();
            $table->unsignedBigInteger('project_type_id')->nullable();
            $table->string('project_type')->nullable();
            $table->text('remark')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_name_masters');
    }
};
