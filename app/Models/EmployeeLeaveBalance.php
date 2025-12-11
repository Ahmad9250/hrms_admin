<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'year',
        'allocated_days',
        'used_days',
        'pending_days',
        'carried_forward_days'
    ];

    protected $casts = [
        'year' => 'integer',
        'allocated_days' => 'integer',
        'used_days' => 'integer',
        'pending_days' => 'integer',
        'carried_forward_days' => 'integer',
    ];

    protected $appends = ['available_days'];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    // Accessors
    public function getAvailableDaysAttribute()
    {
        return $this->allocated_days + $this->carried_forward_days - $this->used_days - $this->pending_days;
    }

    // Methods
    public function canApplyForLeave($requestedDays)
    {
        return $this->getAvailableDaysAttribute() >= $requestedDays;
    }

    public function addPendingDays($days)
    {
        $this->increment('pending_days', $days);
    }

    public function removePendingDays($days)
    {
        $this->decrement('pending_days', $days);
    }

    public function addUsedDays($days)
    {
        $this->increment('used_days', $days);
    }

    public function removeUsedDays($days)
    {
        $this->decrement('used_days', $days);
    }

    // Scopes
    public function scopeForYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeWithAvailableLeaves($query)
    {
        return $query->whereRaw('allocated_days + carried_forward_days - used_days - pending_days > 0');
    }

    // Static methods
    public static function initializeForEmployee(Employee $employee, $year = null)
    {
        $year = $year ?? now()->year;
        
        $activeLeaveTypes = LeaveType::active()->get();
        
        foreach ($activeLeaveTypes as $leaveType) {
            if ($leaveType->isApplicableForEmployee($employee)) {
                static::firstOrCreate([
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveType->id,
                    'year' => $year,
                ], [
                    'allocated_days' => $leaveType->max_days_per_year,
                    'used_days' => 0,
                    'pending_days' => 0,
                    'carried_forward_days' => 0,
                ]);
            }
        }
    }
}