<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Employee extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'employee_id',
        'date_of_birth',
        'gender',
        'marital_status',
        'nationality',
        'national_id',
        'passport_number',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'department_id',
        'designation_id',
        'manager_id',
        'join_date',
        'probation_end_date',
        'contract_end_date',
        'employment_type',
        'status',
        'termination_date',
        'termination_reason',
        'basic_salary',
        'house_allowance',
        'transport_allowance',
        'medical_allowance',
        'other_allowances',
        'salary_currency',
        'payment_frequency',
        'bank_name',
        'bank_account_number',
        'bank_routing_number',
        'bank_swift_code',
        'emergency_contact_name',
        'emergency_contact_relationship',
        'emergency_contact_phone',
        'emergency_contact_email',
        'work_start_time',
        'work_end_time',
        'work_days',
        'timezone',
        'skills',
        'notes',
        'documents',
        'is_remote',
        'office_location',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'join_date' => 'date',
            'probation_end_date' => 'date',
            'contract_end_date' => 'date',
            'termination_date' => 'date',
            'basic_salary' => 'decimal:2',
            'house_allowance' => 'decimal:2',
            'transport_allowance' => 'decimal:2',
            'medical_allowance' => 'decimal:2',
            'other_allowances' => 'decimal:2',
            'work_start_time' => 'datetime:H:i',
            'work_end_time' => 'datetime:H:i',
            'work_days' => 'array',
            'documents' => 'array',
            'is_remote' => 'boolean',
        ];
    }

    /**
     * The attributes that should be encrypted.
     */
    protected function nationalId(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? decrypt($value) : null,
            set: fn ($value) => $value ? encrypt($value) : null,
        );
    }

    protected function passportNumber(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? decrypt($value) : null,
            set: fn ($value) => $value ? encrypt($value) : null,
        );
    }

    protected function bankAccountNumber(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? decrypt($value) : null,
            set: fn ($value) => $value ? encrypt($value) : null,
        );
    }

    protected function bankRoutingNumber(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? decrypt($value) : null,
            set: fn ($value) => $value ? encrypt($value) : null,
        );
    }

    /**
     * Activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'department_id', 'designation_id', 'basic_salary'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the user that owns the employee profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the department that the employee belongs to.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the designation of the employee.
     */
    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    /**
     * Get the manager of the employee.
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Get the employees that report to this employee.
     */
    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'manager_id', 'user_id');
    }

    /**
     * Get the attendance records for the employee.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the leave applications for the employee.
     */
    public function leaveApplications()
    {
        return $this->hasMany(LeaveApplication::class);
    }

    /**
     * Get the leave balances for the employee.
     */
    public function leaveBalances()
    {
        return $this->hasMany(EmployeeLeaveBalance::class);
    }

    /**
     * Get current year's leave balances.
     */
    public function currentYearLeaveBalances()
    {
        return $this->leaveBalances()->forYear(now()->year);
    }

    /**
     * Employee salary records
     */
    public function salaries()
    {
        return $this->hasMany(EmployeeSalary::class);
    }

    /**
     * Current active salary
     */
    public function salary()
    {
        return $this->hasOne(EmployeeSalary::class)
                    ->where('status', 'active')
                    ->where('effective_from', '<=', now())
                    ->where(function ($query) {
                        $query->whereNull('effective_to')
                              ->orWhere('effective_to', '>=', now());
                    })
                    ->latest('effective_from');
    }

    /**
     * Employee payslips
     */
    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }

    /**
     * Get the payroll records for the employee.
     */
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    /**
     * Calculate total salary including allowances.
     */
    public function getTotalSalaryAttribute(): float
    {
        return $this->basic_salary + 
               $this->house_allowance + 
               $this->transport_allowance + 
               $this->medical_allowance + 
               $this->other_allowances;
    }

    /**
     * Get the employee's full name.
     */
    public function getFullNameAttribute(): string
    {
        return $this->user->full_name;
    }

    /**
     * Get the employee's age.
     */
    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    /**
     * Get years of service.
     */
    public function getYearsOfServiceAttribute(): int
    {
        return $this->join_date->diffInYears(now());
    }

    /**
     * Check if employee is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if employee is on probation.
     */
    public function isOnProbation(): bool
    {
        return $this->probation_end_date && $this->probation_end_date->isFuture();
    }

    /**
     * Check if employee is contract-based.
     */
    public function isContract(): bool
    {
        return in_array($this->employment_type, ['contract', 'consultant']);
    }

    /**
     * Scope a query to only include active employees.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to filter by department.
     */
    public function scopeInDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * Scope a query to filter by employment type.
     */
    public function scopeByEmploymentType($query, $type)
    {
        return $query->where('employment_type', $type);
    }

    /**
     * Generate next employee ID.
     */
    public static function generateEmployeeId(): string
    {
        $lastEmployee = static::withTrashed()
            ->orderBy('employee_id', 'desc')
            ->first();

        if (!$lastEmployee) {
            return 'EMP001';
        }

        $lastNumber = (int) substr($lastEmployee->employee_id, 3);
        $nextNumber = $lastNumber + 1;

        return 'EMP' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}