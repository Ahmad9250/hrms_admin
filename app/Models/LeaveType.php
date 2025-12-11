<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class LeaveType extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'code',
        'description',
        'max_days_per_year',
        'max_consecutive_days',
        'min_days_notice',
        'is_paid',
        'is_active',
        'applicable_genders',
        'min_service_months',
        'carry_forward',
        'carry_forward_max_days',
        'approval_required',
        'conditions'
    ];

    protected $casts = [
        'applicable_genders' => 'array',
        'is_paid' => 'boolean',
        'is_active' => 'boolean',
        'carry_forward' => 'boolean',
        'max_days_per_year' => 'integer',
        'max_consecutive_days' => 'integer',
        'min_days_notice' => 'integer',
        'min_service_months' => 'integer',
        'carry_forward_max_days' => 'integer',
    ];

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'code', 'max_days_per_year', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Relationships
    public function leaveApplications()
    {
        return $this->hasMany(LeaveApplication::class);
    }

    public function employeeLeaveBalances()
    {
        return $this->hasMany(EmployeeLeaveBalance::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePaid($query)
    {
        return $query->where('is_paid', true);
    }

    public function scopeForGender($query, $gender)
    {
        return $query->where(function ($q) use ($gender) {
            $q->whereJsonContains('applicable_genders', $gender)
              ->orWhereJsonContains('applicable_genders', 'all')
              ->orWhereNull('applicable_genders');
        });
    }

    // Accessors
    public function getIsCarryForwardAttribute($value)
    {
        return (bool) $value;
    }

    // Methods
    public function isApplicableForEmployee(Employee $employee)
    {
        // Check gender applicability
        if ($this->applicable_genders && !in_array('all', $this->applicable_genders)) {
            if (!in_array($employee->gender, $this->applicable_genders)) {
                return false;
            }
        }

        // Check minimum service months
        if ($this->min_service_months > 0) {
            $serviceMonths = $employee->joining_date->diffInMonths(now());
            if ($serviceMonths < $this->min_service_months) {
                return false;
            }
        }

        return $this->is_active;
    }

    public function getMaxAllowedDays($consecutive = false)
    {
        return $consecutive && $this->max_consecutive_days 
            ? $this->max_consecutive_days 
            : $this->max_days_per_year;
    }
}