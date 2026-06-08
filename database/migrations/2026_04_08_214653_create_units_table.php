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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->bigInteger('created_by')->nullable();
            $table->string('code');
            $table->enum('type', ['Weight', 'Count', 'Length']); // Weight / Count / Length
            $table->boolean('is_allowed')->default(1); // Yes/No
            $table->integer('decimal_point')->default(0);
            $table->longText('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
