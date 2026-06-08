<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_engagements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('retail_contact_id')
                ->constrained('retail_contacts')
                ->restrictOnDelete();
            $table->foreignId('retail_project_id')
                ->comment('Source project template at the time of confirmation')
                ->constrained('retail_projects')
                ->restrictOnDelete();
            $table->string('name');
            $table->longText('description')->nullable();
            $table->date('estimated_start_date')->nullable();
            $table->date('estimated_end_date')->nullable();
            $table->date('actual_start_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->enum('status', [
                'Confirmed', 'In Progress', 'Completed', 'On Hold', 'Cancelled'
            ])->default('Confirmed');
            $table->longText('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['retail_contact_id']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_engagements');
    }
};
