<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_engagement_task_form_submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('retail_engagement_task_id');
            $table->foreign('retail_engagement_task_id', 'ret_eng_task_form_sub_task_fk')
                ->references('id')->on('retail_engagement_tasks')
                ->cascadeOnDelete();
            $table->unique('retail_engagement_task_id', 'ret_eng_task_form_sub_task_uniq');

            $table->unsignedBigInteger('submitted_by')->nullable();
            $table->json('data');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index('submitted_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_engagement_task_form_submissions');
    }
};
