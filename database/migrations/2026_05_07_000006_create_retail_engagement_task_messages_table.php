<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_engagement_task_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('retail_engagement_task_id');
            $table->foreign('retail_engagement_task_id', 'ret_eng_task_msg_task_fk')
                ->references('id')->on('retail_engagement_tasks')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('sender_id')
                ->comment('Auth user who sent the message');
            $table->text('body');
            $table->json('mentions')->nullable()
                ->comment('Array of mentionable IDs (resolved through mentionables config)');
            $table->timestamps();

            $table->index(['retail_engagement_task_id', 'created_at'], 'ret_eng_task_msg_task_ts_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_engagement_task_messages');
    }
};
