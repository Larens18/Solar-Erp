<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('retail_follow_ups', function (Blueprint $table) {
            // Drop the old foreign key
            $table->dropForeign(['dealer_id']);
            // Drop the dealer_id column
            $table->dropColumn('dealer_id');
        });

        Schema::table('retail_follow_ups', function (Blueprint $table) {
            // Add new contact_id column
            $table->unsignedBigInteger('contact_id')->nullable()->after('id');
            // Add foreign key for contact_id
            $table->foreign('contact_id')->references('id')->on('retail_contacts')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('retail_follow_ups', function (Blueprint $table) {
            // Drop the contact_id foreign key
            $table->dropForeign(['contact_id']);
            // Drop the contact_id column
            $table->dropColumn('contact_id');
        });

        Schema::table('retail_follow_ups', function (Blueprint $table) {
            // Re-add dealer_id
            $table->unsignedBigInteger('dealer_id')->after('id');
            // Re-add foreign key
            $table->foreign('dealer_id')->references('id')->on('dealers')->onDelete('cascade');
        });
    }
};
