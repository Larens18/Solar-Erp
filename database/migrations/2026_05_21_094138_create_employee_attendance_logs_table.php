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
        Schema::create('employee_attendance_logs', function (Blueprint $table) {
            $table->id();
            $table->string('attendance_id')->index();
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_name')->nullable();
            $table->string('employee_mobile')->nullable();
            $table->date('punch_date');
            $table->time('punch_time');
            $table->enum('attendance_type', ['App', 'Manual'])->nullable();
            $table->enum('status', ['Present', 'Absent'])->default('Present');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('location')->nullable();
            $table->text('remarks')->nullable();
            $table->enum('attendance_from', ['in_office', 'out_office'])->default('in_office');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_attendance_logs');
    }
};
