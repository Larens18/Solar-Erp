<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retail_engagement_task_participants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('retail_engagement_task_id');
            $table->foreign('retail_engagement_task_id', 'ret_eng_task_part_task_fk')
                ->references('id')->on('retail_engagement_tasks')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('mentionable_id')
                ->comment('ID resolved against the configured mentionables source');
            $table->unsignedBigInteger('added_by')->nullable();
            $table->timestamps();

            $table->unique(
                ['retail_engagement_task_id', 'mentionable_id'],
                'ret_eng_task_part_task_user_uniq'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retail_engagement_task_participants');
    }
};
