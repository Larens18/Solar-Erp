<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('retail_enquiries', function (Blueprint $table) {
            $table->unsignedBigInteger('contact_id')->nullable()->after('dealer_id');
            $table->string('contact_name', 100)->nullable()->after('contact_id');
            $table->string('contact_mobile', 20)->nullable()->after('contact_name');
            $table->string('contact_email', 100)->nullable()->after('contact_mobile');
            $table->string('contact_state', 50)->nullable()->after('contact_email');

            // Add foreign key
            $table->foreign('contact_id')->references('id')->on('retail_contacts')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('retail_enquiries', function (Blueprint $table) {
            $table->dropForeign(['contact_id']);
            $table->dropColumn(['contact_id', 'contact_name', 'contact_mobile', 'contact_email', 'contact_state']);
        });
    }
};
