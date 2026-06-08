<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_engagement_task_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('retail_engagement_task_id');
            $table->foreign('retail_engagement_task_id', 'ret_eng_task_hist_task_fk')
                ->references('id')->on('retail_engagement_tasks')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('actor_id')->nullable()
                ->comment('User who made the change (nullable for system actions)');
            $table->string('field')->nullable()
                ->comment('Field that changed (status, started_at, etc)');
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->string('description');
            $table->timestamps();

            $table->index(['retail_engagement_task_id', 'created_at'], 'ret_eng_task_hist_task_ts_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_engagement_task_histories');
    }
};
