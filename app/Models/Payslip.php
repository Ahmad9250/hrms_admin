<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Payslip extends Model
{
    use LogsActivity;

    protected $fillable = [
        'payslip_number',
        'employee_id',
        'payroll_batch_id',
        'employee_salary_id',
        'pay_period_start',
        'pay_period_end',
        'pay_date',
        'base_salary',
        'overtime_hours',
        'overtime_rate',
        'overtime_pay',
        'house_allowance',
        'transport_allowance',
        'meal_allowance',
        'medical_allowance',
        'other_allowances',
        'total_allowances',
        'gross_pay',
        'bonus',
        'commission',
        'total_earnings',
        'income_tax',
        'pension_contribution',
        'insurance_deduction',
        'loan_deduction',
        'other_deductions',
        'total_deductions',
        'net_pay',
        'days_worked',
        'days_absent',
        'late_days',
        'status',
        'sent_at',
        'viewed_at',
        'breakdown_details',
        'notes',
    ];

    protected $casts = [
        'pay_period_start' => 'date',
        'pay_period_end' => 'date',
        'pay_date' => 'date',
        'sent_at' => 'datetime',
        'viewed_at' => 'datetime',
        'base_salary' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'overtime_rate' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'house_allowance' => 'decimal:2',
        'transport_allowance' => 'decimal:2',
        'meal_allowance' => 'decimal:2',
        'medical_allowance' => 'decimal:2',
        'other_allowances' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'gross_pay' => 'decimal:2',
        'bonus' => 'decimal:2',
        'commission' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'income_tax' => 'decimal:2',
        'pension_contribution' => 'decimal:2',
        'insurance_deduction' => 'decimal:2',
        'loan_deduction' => 'decimal:2',
        'other_deductions' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_pay' => 'decimal:2',
        'breakdown_details' => 'array',
    ];

    // Relationships
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function payrollBatch(): BelongsTo
    {
        return $this->belongsTo(PayrollBatch::class);
    }

    public function employeeSalary(): BelongsTo
    {
        return $this->belongsTo(EmployeeSalary::class);
    }

    // Scopes
    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeForPeriod($query, $start, $end)
    {
        return $query->where('pay_period_start', '>=', $start)
                    ->where('pay_period_end', '<=', $end);
    }

    public function scopeGenerated($query)
    {
        return $query->where('status', '!=', 'draft');
    }

    // Methods
    public function markAsSent(): void
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    public function markAsViewed(): void
    {
        if ($this->status === 'sent') {
            $this->update([
                'status' => 'viewed',
                'viewed_at' => now(),
            ]);
        }
    }

    public function calculateTotals(): void
    {
        // Calculate total allowances
        $totalAllowances = $this->house_allowance + $this->transport_allowance + 
                          $this->meal_allowance + $this->medical_allowance + 
                          $this->other_allowances;

        // Calculate gross pay
        $grossPay = $this->base_salary + $totalAllowances + $this->overtime_pay;

        // Calculate total earnings
        $totalEarnings = $grossPay + $this->bonus + $this->commission;

        // Calculate total deductions
        $totalDeductions = $this->income_tax + $this->pension_contribution + 
                          $this->insurance_deduction + $this->loan_deduction + 
                          $this->other_deductions;

        // Calculate net pay
        $netPay = $totalEarnings - $totalDeductions;

        $this->update([
            'total_allowances' => $totalAllowances,
            'gross_pay' => $grossPay,
            'total_earnings' => $totalEarnings,
            'total_deductions' => $totalDeductions,
            'net_pay' => $netPay,
        ]);
    }

    // Generate payslip number
    public static function generatePayslipNumber($employeeId, $payDate): string
    {
        $date = $payDate instanceof \Carbon\Carbon ? $payDate : \Carbon\Carbon::parse($payDate);
        return 'PS-' . str_pad($employeeId, 4, '0', STR_PAD_LEFT) . '-' . $date->format('Ym') . '-' . 
               str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
    }

    // Activity log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'net_pay', 'total_earnings', 'total_deductions'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
