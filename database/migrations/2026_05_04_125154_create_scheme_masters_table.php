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
        Schema::create('scheme_masters', function (Blueprint $table) {
            $table->id();
            $table->string('scheme_name');
            $table->string('scheme_code');
            $table->unsignedBigInteger('project_type_id')->nullable();
            $table->string('project_type')->nullable();
            $table->longText('remark')->nullable();
            $table->boolean('status')->default(1);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheme_masters');
    }
};
