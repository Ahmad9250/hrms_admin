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
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->date('date');
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->decimal('latitude_in', 10, 8)->nullable(); // Check-in location
            $table->decimal('longitude_in', 11, 8)->nullable();
            $table->decimal('latitude_out', 10, 8)->nullable(); // Check-out location
            $table->decimal('longitude_out', 11, 8)->nullable();
            $table->string('check_in_ip', 45)->nullable();
            $table->string('check_out_ip', 45)->nullable();
            $table->text('check_in_note')->nullable();
            $table->text('check_out_note')->nullable();
            $table->enum('status', ['present', 'absent', 'half_day', 'late', 'early_out'])->default('present');
            $table->integer('total_hours')->nullable(); // In minutes
            $table->integer('break_hours')->default(0); // In minutes
            $table->integer('overtime_hours')->default(0); // In minutes
            $table->boolean('is_holiday')->default(false);
            $table->boolean('is_weekend')->default(false);
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['employee_id', 'date']);
            $table->index(['date', 'status']);
            $table->unique(['employee_id', 'date']); // One attendance record per employee per day
            
            // Foreign Keys
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::create('break_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('attendance_id');
            $table->time('break_start');
            $table->time('break_end')->nullable();
            $table->enum('break_type', ['lunch', 'tea', 'personal', 'meeting', 'other'])->default('lunch');
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->foreign('attendance_id')->references('id')->on('attendance')->onDelete('cascade');
            $table->index('attendance_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('break_logs');
        Schema::dropIfExists('attendance');
    }
};