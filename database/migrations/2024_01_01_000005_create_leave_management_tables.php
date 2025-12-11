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
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->integer('max_days_per_year');
            $table->integer('max_consecutive_days')->nullable();
            $table->integer('min_days_notice')->default(1); // Minimum days notice required
            $table->boolean('is_paid')->default(true);
            $table->boolean('is_active')->default(true);
            $table->json('applicable_genders')->nullable(); // ['male', 'female', 'all']
            $table->integer('min_service_months')->default(0); // Minimum service months required
            $table->boolean('carry_forward')->default(false); // Can unused leaves carry forward
            $table->integer('carry_forward_max_days')->nullable();
            $table->enum('approval_required', ['none', 'manager', 'hr', 'admin'])->default('manager');
            $table->text('conditions')->nullable(); // Additional conditions/rules
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'created_at']);
        });

        Schema::create('employee_leave_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('leave_type_id');
            $table->year('year');
            $table->integer('allocated_days');
            $table->integer('used_days')->default(0);
            $table->integer('pending_days')->default(0); // Days in pending leave applications
            $table->integer('carried_forward_days')->default(0);
            $table->integer('available_days')->storedAs('allocated_days + carried_forward_days - used_days - pending_days');
            $table->timestamps();

            $table->unique(['employee_id', 'leave_type_id', 'year']);
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('leave_type_id')->references('id')->on('leave_types')->onDelete('cascade');
            $table->index(['employee_id', 'year']);
        });

        Schema::create('leave_applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('leave_type_id');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('total_days');
            $table->text('reason');
            $table->text('comments')->nullable(); // Employee comments
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->unsignedBigInteger('applied_to')->nullable(); // Manager/HR who should approve
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_comments')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->json('attachments')->nullable(); // Medical certificates, etc.
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->boolean('half_day')->default(false);
            $table->enum('half_day_type', ['first_half', 'second_half'])->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('leave_type_id')->references('id')->on('leave_types');
            $table->foreign('applied_to')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('rejected_by')->references('id')->on('users')->onDelete('set null');
            
            $table->index(['employee_id', 'status']);
            $table->index(['status', 'start_date']);
            $table->index(['applied_to', 'status']);
        });

        Schema::create('leave_application_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('leave_application_id');
            $table->unsignedBigInteger('approver_id');
            $table->enum('level', ['manager', 'hr', 'admin']); // Approval hierarchy
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('comments')->nullable();
            $table->timestamp('action_taken_at')->nullable();
            $table->timestamps();

            $table->foreign('leave_application_id')->references('id')->on('leave_applications')->onDelete('cascade');
            $table->foreign('approver_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['leave_application_id', 'level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_application_approvals');
        Schema::dropIfExists('leave_applications');
        Schema::dropIfExists('employee_leave_balances');
        Schema::dropIfExists('leave_types');
    }
};