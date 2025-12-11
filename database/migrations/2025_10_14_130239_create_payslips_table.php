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
        Schema::create('payslips', function (Blueprint $table) {
            $table->id();
            $table->string('payslip_number')->unique();
            
            // Relations
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('payroll_batch_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('employee_salary_id')->constrained()->onDelete('cascade');
            
            // Period and dates
            $table->date('pay_period_start');
            $table->date('pay_period_end');
            $table->date('pay_date');
            
            // Salary breakdown
            $table->decimal('base_salary', 10, 2);
            $table->decimal('overtime_hours', 8, 2)->default(0);
            $table->decimal('overtime_rate', 8, 2)->default(0);
            $table->decimal('overtime_pay', 10, 2)->default(0);
            
            // Allowances
            $table->decimal('house_allowance', 8, 2)->default(0);
            $table->decimal('transport_allowance', 8, 2)->default(0);
            $table->decimal('meal_allowance', 8, 2)->default(0);
            $table->decimal('medical_allowance', 8, 2)->default(0);
            $table->decimal('other_allowances', 8, 2)->default(0);
            $table->decimal('total_allowances', 10, 2)->default(0);
            
            // Earnings
            $table->decimal('gross_pay', 10, 2);
            $table->decimal('bonus', 8, 2)->default(0);
            $table->decimal('commission', 8, 2)->default(0);
            $table->decimal('total_earnings', 10, 2);
            
            // Deductions
            $table->decimal('income_tax', 8, 2)->default(0);
            $table->decimal('pension_contribution', 8, 2)->default(0);
            $table->decimal('insurance_deduction', 8, 2)->default(0);
            $table->decimal('loan_deduction', 8, 2)->default(0);
            $table->decimal('other_deductions', 8, 2)->default(0);
            $table->decimal('total_deductions', 10, 2)->default(0);
            
            // Final calculation
            $table->decimal('net_pay', 10, 2);
            
            // Attendance info
            $table->integer('days_worked')->default(0);
            $table->integer('days_absent')->default(0);
            $table->integer('late_days')->default(0);
            
            // Status and additional info
            $table->enum('status', ['draft', 'generated', 'sent', 'viewed'])->default('draft');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->json('breakdown_details')->nullable(); // Store detailed breakdown
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['employee_id', 'pay_date']);
            $table->index(['payroll_batch_id', 'status']);
            $table->index('pay_period_start');
            $table->index('pay_period_end');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payslips');
    }
};
