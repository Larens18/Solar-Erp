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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // 1. Foreign/Reference IDs (Order wise automatically set honge)
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('student_id')->nullable()->index();
            $table->unsignedBigInteger('hostel_id')->nullable()->index();

            // Inhe bina 'after' ke likho, ye hostel_id ke neeche hi aayenge
            $table->unsignedBigInteger('warden_id')->nullable()->index();
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->unsignedBigInteger('student_user_id')->nullable()->index();

            $table->unsignedBigInteger('enq_id')->nullable()->index();
            $table->unsignedBigInteger('leave_id')->nullable()->index();
            $table->unsignedBigInteger('attendance_id')->nullable()->index();
            $table->unsignedBigInteger('complaint_id')->nullable()->index();
            $table->enum('complaint_type', ['create', 'approve', 'resolved', 'reject'])
                ->nullable()->index();
            $table->unsignedBigInteger('payment_id')->nullable()->index();

            // 2. View Status Flags
            $table->tinyInteger('is_view_admin')->default(0);
            $table->tinyInteger('is_view_warden')->default(0);
            $table->tinyInteger('is_view_student')->default(0);
            $table->tinyInteger('is_view_parent')->default(0);

            // 3. Delete Flags
            $table->tinyInteger('is_deleted_admin')->default(0)->index();
            $table->tinyInteger('is_deleted_warden')->default(0)->index();
            $table->tinyInteger('is_deleted_student')->default(0)->index();
            $table->tinyInteger('is_deleted_parent')->default(0)->index();

            // 4. Other Details
            $table->string('name')->nullable();
            $table->enum('leave_created', ['Warden', 'Reject', 'Student'])->nullable();
            $table->string('model_type')->nullable()->index();

            // Legacy/Backup column
            $table->boolean('is_view')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
