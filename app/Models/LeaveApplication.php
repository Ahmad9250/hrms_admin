<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class LeaveApplication extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'comments',
        'status',
        'applied_to',
        'approved_by',
        'approved_at',
        'approval_comments',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
        'attachments',
        'emergency_contact_name',
        'emergency_contact_phone',
        'half_day',
        'half_day_type'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'attachments' => 'array',
        'half_day' => 'boolean',
        'total_days' => 'integer',
    ];

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'start_date', 'end_date', 'total_days'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function appliedTo()
    {
        return $this->belongsTo(User::class, 'applied_to');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function approvals()
    {
        return $this->hasMany(LeaveApplicationApproval::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now())
                    ->where('status', 'approved');
    }

    public function scopeCurrent($query)
    {
        return $query->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->where('status', 'approved');
    }

    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
              ->orWhereBetween('end_date', [$startDate, $endDate])
              ->orWhere(function ($subQ) use ($startDate, $endDate) {
                  $subQ->where('start_date', '<=', $startDate)
                       ->where('end_date', '>=', $endDate);
              });
        });
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => ['text' => 'Pending', 'class' => 'bg-yellow-100 text-yellow-800'],
            'approved' => ['text' => 'Approved', 'class' => 'bg-green-100 text-green-800'],
            'rejected' => ['text' => 'Rejected', 'class' => 'bg-red-100 text-red-800'],
            'cancelled' => ['text' => 'Cancelled', 'class' => 'bg-gray-100 text-gray-800'],
        };
    }

    public function getDurationInDaysAttribute()
    {
        if ($this->half_day) {
            return 0.5;
        }

        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function getIsEditableAttribute()
    {
        return $this->status === 'pending' && $this->start_date->isFuture();
    }

    public function getIsCancellableAttribute()
    {
        return in_array($this->status, ['pending', 'approved']) && $this->start_date->isFuture();
    }

    // Methods
    public function calculateTotalDays()
    {
        if ($this->half_day) {
            return 0.5;
        }

        $startDate = Carbon::parse($this->start_date);
        $endDate = Carbon::parse($this->end_date);
        
        // Calculate only weekdays (exclude weekends)
        $totalDays = 0;
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            if ($currentDate->isWeekday()) {
                $totalDays++;
            }
            $currentDate->addDay();
        }

        return $totalDays;
    }

    public function approve($approver, $comments = null)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'approval_comments' => $comments,
        ]);

        // Update employee leave balance
        $this->updateLeaveBalance('approve');

        // Log activity
        activity()
            ->performedOn($this)
            ->causedBy($approver)
            ->log('Leave application approved');

        return $this;
    }

    public function reject($rejector, $reason)
    {
        $this->update([
            'status' => 'rejected',
            'rejected_by' => $rejector->id,
            'rejected_at' => now(),
            'rejection_reason' => $reason,
        ]);

        // Update employee leave balance (remove pending days)
        $this->updateLeaveBalance('reject');

        // Log activity
        activity()
            ->performedOn($this)
            ->causedBy($rejector)
            ->log('Leave application rejected');

        return $this;
    }

    public function cancel()
    {
        $originalStatus = $this->status;
        
        $this->update(['status' => 'cancelled']);

        // Update employee leave balance
        if ($originalStatus === 'pending') {
            $this->updateLeaveBalance('reject'); // Remove pending days
        } elseif ($originalStatus === 'approved') {
            $this->updateLeaveBalance('cancel'); // Add back used days
        }

        // Log activity
        activity()
            ->performedOn($this)
            ->causedBy(auth()->user())
            ->log('Leave application cancelled');

        return $this;
    }

    protected function updateLeaveBalance($action)
    {
        $balance = EmployeeLeaveBalance::where([
            'employee_id' => $this->employee_id,
            'leave_type_id' => $this->leave_type_id,
            'year' => $this->start_date->year,
        ])->first();

        if (!$balance) {
            return;
        }

        switch ($action) {
            case 'apply':
                $balance->addPendingDays($this->total_days);
                break;
            case 'approve':
                $balance->removePendingDays($this->total_days);
                $balance->addUsedDays($this->total_days);
                break;
            case 'reject':
                $balance->removePendingDays($this->total_days);
                break;
            case 'cancel':
                $balance->removeUsedDays($this->total_days);
                break;
        }
    }

    public function hasConflict()
    {
        return static::where('employee_id', $this->employee_id)
            ->where('id', '!=', $this->id)
            ->whereIn('status', ['pending', 'approved'])
            ->forDateRange($this->start_date, $this->end_date)
            ->exists();
    }

    protected static function booted()
    {
        static::creating(function ($leaveApplication) {
            $leaveApplication->total_days = $leaveApplication->calculateTotalDays();
        });

        static::created(function ($leaveApplication) {
            $leaveApplication->updateLeaveBalance('apply');
        });

        static::updating(function ($leaveApplication) {
            if ($leaveApplication->isDirty(['start_date', 'end_date', 'half_day'])) {
                $leaveApplication->total_days = $leaveApplication->calculateTotalDays();
            }
        });
    }
}