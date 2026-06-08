<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_sales_orders', function (Blueprint $table) {
            $table->id();
            $table->string('sales_order_number')->unique();
            $table->unsignedBigInteger('quotation_id')->nullable();
            $table->unsignedBigInteger('enquiry_id')->nullable();
            $table->unsignedBigInteger('contact_id')->nullable();
            $table->string('source')->nullable();
            $table->date('sales_order_date')->nullable();
            $table->date('delivery_date')->nullable();

            $table->decimal('total_sub', 15, 2)->default(0);
            $table->decimal('taxable_amount', 15, 2)->default(0);
            $table->decimal('total_gst_percent', 5, 2)->default(0);
            $table->decimal('gst_tax_amount', 15, 2)->default(0);
            $table->decimal('grand_total_amount', 15, 2)->default(0);
            $table->integer('total_items')->default(0);
            $table->integer('total_kits')->default(0);
            $table->decimal('cgst_amount', 15, 2)->default(0);
            $table->decimal('sgst_amount', 15, 2)->default(0);
            $table->decimal('igst_amount', 15, 2)->default(0);
            $table->decimal('cgst_cgst_percent', 5, 2)->default(0);
            $table->decimal('sgst_sgst_percent', 5, 2)->default(0);
            $table->decimal('igst_igst_percent', 5, 2)->default(0);

            $table->string('consignee_name')->nullable();
            $table->string('consignee_mobile')->nullable();
            $table->string('consignee_gst')->nullable();
            $table->text('consignee_address')->nullable();
            $table->string('consignee_pincode')->nullable();
            $table->string('consignee_city')->nullable();
            $table->string('consignee_state')->nullable();
            $table->string('consignee_state_code')->nullable();

            $table->string('buyer_name')->nullable();
            $table->string('buyer_mobile')->nullable();
            $table->string('buyer_gst')->nullable();
            $table->text('buyer_address')->nullable();
            $table->string('buyer_pincode')->nullable();
            $table->string('buyer_city')->nullable();
            $table->string('buyer_state')->nullable();
            $table->string('buyer_state_code')->nullable();

            $table->string('place_of_supply')->nullable();
            $table->string('status')->default('Pending');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_sales_orders');
    }
};
