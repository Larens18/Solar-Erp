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
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            // Core Details from Image
            $table->string('name')->unique();
            $table->unsignedBigInteger('incharge_id');
            $table->string('incharge_mobile_no', 10)->unique();

            // Tax & Identification
            $table->string('gst_no', 20)->nullable();
            $table->string('pan', 15)->nullable();

            // Address Details
            $table->text('address')->nullable();
            $table->string('city');
            $table->string('state');
            $table->string('pincode', 10);

            // Metadata
            $table->longText('remarks')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->softDeletes(); // For SoftDelete functionality
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
