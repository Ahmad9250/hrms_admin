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
        Schema::create('payroll_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_number')->unique();
            $table->string('title'); // e.g., "October 2025 Payroll"
            $table->text('description')->nullable();
            
            // Period information
            $table->date('pay_period_start');
            $table->date('pay_period_end');
            $table->date('pay_date');
            
            // Processing information
            $table->enum('status', ['draft', 'processing', 'completed', 'cancelled'])->default('draft');
            $table->foreignId('processed_by')->nullable()->constrained('users');
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            
            // Financial summary
            $table->decimal('total_gross_pay', 12, 2)->default(0);
            $table->decimal('total_deductions', 12, 2)->default(0);
            $table->decimal('total_net_pay', 12, 2)->default(0);
            $table->integer('employee_count')->default(0);
            
            // Additional information
            $table->json('processing_notes')->nullable();
            $table->json('batch_settings')->nullable(); // Store batch-specific settings
            
            $table->timestamps();
            
            // Indexes
            $table->index(['status', 'pay_date']);
            $table->index('pay_period_start');
            $table->index('pay_period_end');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_batches');
    }
};
