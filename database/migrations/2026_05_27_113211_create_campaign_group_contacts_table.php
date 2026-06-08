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
        Schema::create('campaign_group_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('group_name')->nullable();
            $table->longText('remark')->nullable();
            $table->string('created_by')->nullable();
            // $table->string('status')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_group_contacts');
    }
};
