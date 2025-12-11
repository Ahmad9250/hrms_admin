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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('employee_id')->unique(); // Company employee ID (e.g., EMP001)
            
            // Personal Information
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other', 'prefer_not_to_say'])->nullable();
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable();
            $table->string('nationality')->nullable();
            $table->string('national_id')->nullable(); // Encrypted
            $table->string('passport_number')->nullable(); // Encrypted
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->nullable();
            
            // Employment Details
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('designation_id');
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->date('join_date');
            $table->date('probation_end_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'intern', 'consultant'])->default('full_time');
            $table->enum('status', ['active', 'inactive', 'terminated', 'resigned', 'on_leave'])->default('active');
            $table->date('termination_date')->nullable();
            $table->text('termination_reason')->nullable();
            
            // Salary Information
            $table->decimal('basic_salary', 12, 2);
            $table->decimal('house_allowance', 10, 2)->default(0);
            $table->decimal('transport_allowance', 10, 2)->default(0);
            $table->decimal('medical_allowance', 10, 2)->default(0);
            $table->decimal('other_allowances', 10, 2)->default(0);
            $table->enum('salary_currency', ['USD', 'EUR', 'GBP', 'INR'])->default('USD');
            $table->enum('payment_frequency', ['monthly', 'bi_weekly', 'weekly'])->default('monthly');
            
            // Bank Details (Encrypted)
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable(); // Encrypted
            $table->string('bank_routing_number')->nullable(); // Encrypted
            $table->string('bank_swift_code')->nullable();
            
            // Emergency Contact
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_relationship')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('emergency_contact_email')->nullable();
            
            // Work Schedule
            $table->time('work_start_time')->default('09:00:00');
            $table->time('work_end_time')->default('17:00:00');
            $table->json('work_days')->nullable(); // ['monday', 'tuesday', ...] 
            $table->string('timezone')->default('UTC');
            
            // Additional Information
            $table->text('skills')->nullable(); // JSON array of skills
            $table->text('notes')->nullable();
            $table->json('documents')->nullable(); // Array of document file paths
            $table->boolean('is_remote')->default(false);
            $table->string('office_location')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['status', 'department_id']);
            $table->index(['employment_type', 'status']);
            $table->index(['join_date', 'status']);
            $table->index('manager_id');
            
            // Foreign Keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('department_id')->references('id')->on('departments');
            $table->foreign('designation_id')->references('id')->on('designations');
            $table->foreign('manager_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};