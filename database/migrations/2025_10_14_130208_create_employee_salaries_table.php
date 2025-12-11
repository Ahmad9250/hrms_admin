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
        Schema::create('employee_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            
            // Basic salary information
            $table->decimal('base_salary', 10, 2);
            $table->string('pay_frequency')->default('monthly'); // monthly, weekly, bi-weekly
            $table->string('currency', 3)->default('USD');
            
            // Allowances
            $table->decimal('house_allowance', 8, 2)->default(0);
            $table->decimal('transport_allowance', 8, 2)->default(0);
            $table->decimal('meal_allowance', 8, 2)->default(0);
            $table->decimal('medical_allowance', 8, 2)->default(0);
            $table->decimal('other_allowances', 8, 2)->default(0);
            
            // Deductions
            $table->decimal('tax_rate', 5, 2)->default(0); // Percentage
            $table->decimal('pension_contribution', 8, 2)->default(0);
            $table->decimal('insurance_deduction', 8, 2)->default(0);
            $table->decimal('other_deductions', 8, 2)->default(0);
            
            // Status and dates
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            
            // Additional information
            $table->text('notes')->nullable();
            $table->json('additional_benefits')->nullable(); // Store as JSON for flexibility
            
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['employee_id', 'status']);
            $table->index('effective_from');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_salaries');
    }
};
