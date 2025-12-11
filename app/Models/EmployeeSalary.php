<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class EmployeeSalary extends Model
{
    use LogsActivity;

    protected $fillable = [
        'employee_id',
        'base_salary',
        'pay_frequency',
        'currency',
        'house_allowance',
        'transport_allowance',
        'meal_allowance',
        'medical_allowance',
        'other_allowances',
        'tax_rate',
        'pension_contribution',
        'insurance_deduction',
        'other_deductions',
        'status',
        'effective_from',
        'effective_to',
        'notes',
        'additional_benefits',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'house_allowance' => 'decimal:2',
        'transport_allowance' => 'decimal:2',
        'meal_allowance' => 'decimal:2',
        'medical_allowance' => 'decimal:2',
        'other_allowances' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'pension_contribution' => 'decimal:2',
        'insurance_deduction' => 'decimal:2',
        'other_deductions' => 'decimal:2',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'additional_benefits' => 'array',
    ];

    // Relationships
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class);
    }

    // Calculated properties
    public function getTotalAllowancesAttribute(): float
    {
        return $this->house_allowance + $this->transport_allowance + 
               $this->meal_allowance + $this->medical_allowance + 
               $this->other_allowances;
    }

    public function getTotalDeductionsAttribute(): float
    {
        return $this->pension_contribution + $this->insurance_deduction + 
               $this->other_deductions;
    }

    public function getGrossSalaryAttribute(): float
    {
        return $this->base_salary + $this->total_allowances;
    }

    public function getNetSalaryAttribute(): float
    {
        $taxAmount = ($this->gross_salary * $this->tax_rate) / 100;
        return $this->gross_salary - $taxAmount - $this->total_deductions;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeEffectiveOn($query, $date)
    {
        return $query->where('effective_from', '<=', $date)
                    ->where(function ($q) use ($date) {
                        $q->whereNull('effective_to')
                          ->orWhere('effective_to', '>=', $date);
                    });
    }

    // Activity log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['base_salary', 'status', 'effective_from', 'effective_to'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
