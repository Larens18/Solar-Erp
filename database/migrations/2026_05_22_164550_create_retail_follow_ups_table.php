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
        Schema::create('retail_follow_ups', function (Blueprint $table) {
    
            $table->id();
            $table->unsignedBigInteger('dealer_id');
            $table->unsignedBigInteger('enquiry_id')->nullable();
            $table->unsignedBigInteger('quotation_id')->nullable();
            $table->unsignedBigInteger('follow_by');
            $table->string('follow_type', 50);
            $table->string('follow_date', 50);
            $table->string('follow_time', 50);
            $table->string('follow_client_name', 50)->nullable();
            $table->string('follow_client_mobile', 50)->nullable();
            $table->string('follow_client_email', 50)->nullable();
          
             $table->longText('follow_remarks')->nullable();
            $table->string('follow_submitted_by', 100)->nullable();

            $table->foreign('dealer_id')->references('id')->on('dealers')->onDelete('cascade');
            $table->foreign('enquiry_id')->references('id')->on('enquiries')->onDelete('set null');
            $table->foreign('quotation_id')->references('id')->on('quotations')->onDelete('set null');
            $table->foreign('follow_by')->references('id')->on('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retail_follow_ups');
    }
};
