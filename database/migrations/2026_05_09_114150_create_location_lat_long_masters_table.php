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
        Schema::create('location_lat_long_masters', function (Blueprint $table) {
            $table->id();
            $table->string('item_master_margin')->default('0'); // kept for backward compatibility
            $table->string('office_name')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->double('radius')->nullable(); // radius in meters
            $table->longText('description')->nullable(); // description acts as remark
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('location_lat_long_masters');
    }
};
