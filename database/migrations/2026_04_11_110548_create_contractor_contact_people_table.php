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
        Schema::create('contractor_contact_people', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contractor_id')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_mobile', 20)->nullable();
            $table->string('contact_email')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contractor_contact_people');
    }
};
