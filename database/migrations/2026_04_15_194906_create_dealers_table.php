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
        Schema::create('dealers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile', 10)->unique(); // Sirf 10 characters allow honge
            $table->string('email')->nullable();
            // Enum set kiya: Sirf ye 3 values hi allow hongi
            $table->string('gst_no', 15)->nullable();
            $table->string('pan', 10)->nullable();
            $table->longText('remarks')->nullable();
            $table->text('address')->nullable();
            $table->string('pincode', 6)->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('user_id')->nullable();
            $table->softDeletes(); // - SoftDelete column
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dealers');
    }
};
