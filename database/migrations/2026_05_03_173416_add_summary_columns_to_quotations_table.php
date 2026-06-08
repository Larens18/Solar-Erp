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
        Schema::table('quotations', function (Blueprint $table) {
                // `$table->decimal('taxable_amount', 12, 2)->default(0)->after('subtotal');
                // $table->decimal('gst_percent', 8, 2)->default(0)->after('taxable_amount');
                // $table->integer('total_items')->default(0)->after('gst_percent');
                // $table->integer('total_kits')->default(0)->after('total_items');
                // $table->string('delivery_note')->nullable()->after('dispatch_godown');
                // $table->string('dispatch_doc_no')->nullable()->after('dispatch_godown');
                // $table->string('delivery_note_date')->nullable()->after('dispatch_godown');
                // $table->string('dispatched_through')->nullable()->after('dispatch_godown');
                // $table->`string('declaration')->nullable()->after('dispatch_godown');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            //
        });
    }
};
