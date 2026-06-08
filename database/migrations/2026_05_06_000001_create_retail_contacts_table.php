<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 20);
            $table->string('alternate_phone', 20)->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable();
            $table->enum('contact_type', ['Individual', 'Business'])->default('Individual');
            $table->string('company_name')->nullable();
            $table->string('designation')->nullable();
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('district')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode', 10)->nullable();
            $table->string('country')->default('India');
            $table->enum('source', [
                'Walk-in', 'Reference', 'Website', 'Social Media',
                'Advertisement', 'Cold Call', 'Exhibition', 'Other'
            ])->default('Walk-in');
            $table->string('interest')->nullable();
            $table->longText('notes')->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['phone']);
            $table->index(['email']);
            $table->index(['district', 'state']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_contacts');
    }
};
