<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // // 🔹 Simple unsigned (NO FK)

    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();

            $table->string('quotation_no')->nullable();
            $table->string('quotation_date')->nullable();
            $table->unsignedBigInteger('dealer_id')->nullable();
            $table->unsignedBigInteger('enquiry_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Converted','Won'])->default('Pending');
            $table->string('ship_to')->nullable();
            $table->string('payment_terms')->nullable();
            $table->string('delivery_terms')->nullable();
            $table->string('dispatch_godown')->nullable();
            $table->string('reference_no')->nullable();
            $table->string('valid_till')->nullable();
            $table->string('is_consignee')->nullable();
            $table->string('consignee_name')->nullable();
            $table->string('consignee_mobile')->nullable();
            $table->string('consignee_gst')->nullable();
            $table->string('consignee_address')->nullable();
            $table->string('consignee_pincode')->nullable();
            $table->string('consignee_city')->nullable();
            $table->string('consignee_state')->nullable();
            $table->string('consignee_state_code')->nullable();
            $table->string('buyer_name')->nullable();
            $table->string('buyer_mobile')->nullable();
            $table->string('buyer_gst')->nullable();
            $table->string('buyer_address')->nullable();
            $table->string('buyer_pincode')->nullable();
            $table->string('buyer_city')->nullable();
            $table->string('buyer_state')->nullable();
            $table->string('buyer_state_code')->nullable();
            $table->string('place_of_supply')->nullable();
            $table->string('delivery_note')->nullable();
            $table->string('dispatch_doc_no')->nullable();
            $table->string('delivery_note_date')->nullable();
            $table->string('dispatched_through')->nullable();
            $table->string('declaration')->nullable();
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
            $table->longText('remarks')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
