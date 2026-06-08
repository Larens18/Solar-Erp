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
        Schema::create('retail_enquiries', function (Blueprint $table) {
            $table->id();
             $table->string('enq_no', 20)->unique();
            $table->date('enq_date');

            $table->unsignedBigInteger('dealer_id')->nullable();
            $table->unsignedBigInteger('enquiry_created_by')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('dealer_mobile', 20)->nullable();
            $table->string('dealer_email', 100)->nullable();
            $table->string('dealer_state', 50)->nullable();
            $table->string('dealer_city', 50)->nullable();

            $table->string('source', 50);
            $table->string('priority', 20)->nullable();

            $table->decimal('net_amount', 12, 2)->nullable();

            $table->longText('remarks')->nullable();
            $table->string('enquiry_name')->nullable();
            $table->longText('enquiry_description')->nullable();
            $table->enum('status', ['New', 'Quoted', 'Follow-up', 'Won', 'Lost', 'Deferred'])->default('New');

            $table->string('total_sub')->nullable();
            $table->string('taxable_amount')->nullable();
            $table->string('total_gst_percent')->nullable();
            $table->string('gst_tax_amount')->nullable();
            $table->string('grand_total_amount')->nullable();
            $table->string('total_items')->nullable();
            $table->string('total_kits')->nullable();
            $table->string('cgst_amount')->nullable();
            $table->string('sgst_amount')->nullable();
            $table->string('igst_amount')->nullable();
            $table->string('cgst_cgst_percent')->nullable();
            $table->string('sgst_sgst_percent')->nullable();
            $table->string('igst_igst_percent')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retail_enquiries');
    }
};
