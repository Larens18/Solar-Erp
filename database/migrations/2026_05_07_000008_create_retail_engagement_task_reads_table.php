<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_engagement_task_reads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('retail_engagement_task_id');
            $table->foreign('retail_engagement_task_id', 'ret_eng_task_read_task_fk')
                ->references('id')->on('retail_engagement_tasks')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('last_read_message_id')->nullable();
            $table->timestamp('last_read_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['retail_engagement_task_id', 'user_id'],
                'ret_eng_task_read_task_user_uniq'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_engagement_task_reads');
    }
};
