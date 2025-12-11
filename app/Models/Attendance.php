<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'employee_id',
        'date',
        'check_in_time',
        'check_out_time',
        'latitude_in',
        'longitude_in',
        'latitude_out',
        'longitude_out',
        'check_in_ip',
        'check_out_ip',
        'check_in_note',
        'check_out_note',
        'status',
        'total_hours',
        'break_hours',
        'overtime_hours',
        'is_holiday',
        'is_weekend',
        'approved_by',
        'approved_at',
        'admin_note',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'check_in_time' => 'datetime:H:i',
            'check_out_time' => 'datetime:H:i',
            'latitude_in' => 'decimal:8',
            'longitude_in' => 'decimal:8',
            'latitude_out' => 'decimal:8',
            'longitude_out' => 'decimal:8',
            'is_holiday' => 'boolean',
            'is_weekend' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'check_in_time', 'check_out_time', 'total_hours'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the employee that owns the attendance.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who approved this attendance.
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the break logs for this attendance.
     */
    public function breakLogs()
    {
        return $this->hasMany(BreakLog::class);
    }

    /**
     * Calculate total working hours in minutes.
     */
    public function calculateWorkingHours(): int
    {
        if (!$this->check_in_time || !$this->check_out_time) {
            return 0;
        }

        $checkIn = Carbon::parse($this->check_in_time);
        $checkOut = Carbon::parse($this->check_out_time);
        
        $totalMinutes = $checkOut->diffInMinutes($checkIn);
        $workingMinutes = $totalMinutes - $this->break_hours;

        return max(0, $workingMinutes);
    }

    /**
     * Calculate overtime hours in minutes.
     */
    public function calculateOvertimeHours(): int
    {
        $workingMinutes = $this->calculateWorkingHours();
        $standardWorkingMinutes = 8 * 60; // 8 hours in minutes

        return max(0, $workingMinutes - $standardWorkingMinutes);
    }

    /**
     * Check if employee is late.
     */
    public function isLate(): bool
    {
        if (!$this->check_in_time || !$this->employee) {
            return false;
        }

        $expectedTime = Carbon::parse($this->employee->work_start_time);
        $actualTime = Carbon::parse($this->check_in_time);

        return $actualTime->gt($expectedTime->addMinutes(15)); // 15 minutes grace period
    }

    /**
     * Check if employee left early.
     */
    public function isEarlyOut(): bool
    {
        if (!$this->check_out_time || !$this->employee) {
            return false;
        }

        $expectedTime = Carbon::parse($this->employee->work_end_time);
        $actualTime = Carbon::parse($this->check_out_time);

        return $actualTime->lt($expectedTime->subMinutes(15)); // 15 minutes grace period
    }

    /**
     * Get formatted working hours.
     */
    public function getFormattedWorkingHoursAttribute(): string
    {
        $minutes = $this->total_hours ?? $this->calculateWorkingHours();
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        return sprintf('%d:%02d', $hours, $mins);
    }

    /**
     * Get formatted overtime hours.
     */
    public function getFormattedOvertimeHoursAttribute(): string
    {
        $minutes = $this->overtime_hours;
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        return sprintf('%d:%02d', $hours, $mins);
    }

    /**
     * Get distance from office (if coordinates available).
     */
    public function getDistanceFromOffice(): ?float
    {
        // This would integrate with your office location settings
        // For now, return null - implement based on your office coordinates
        return null;
    }

    /**
     * Auto-update attendance status based on times.
     */
    public function updateStatus(): void
    {
        if ($this->is_holiday) {
            $this->status = 'present';
        } elseif (!$this->check_in_time) {
            $this->status = 'absent';
        } elseif ($this->isLate()) {
            $this->status = 'late';
        } elseif ($this->isEarlyOut()) {
            $this->status = 'early_out';
        } elseif ($this->total_hours && $this->total_hours < 4 * 60) { // Less than 4 hours
            $this->status = 'half_day';
        } else {
            $this->status = 'present';
        }

        $this->save();
    }

    /**
     * Scope a query to only include today's attendance.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    /**
     * Scope a query to only include this month's attendance.
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('date', now()->month)
                    ->whereYear('date', now()->year);
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Create or update today's attendance for check-in.
     */
    public static function checkIn($employeeId, $latitude = null, $longitude = null, $note = null)
    {
        $today = today();
        
        $attendance = static::firstOrCreate(
            ['employee_id' => $employeeId, 'date' => $today],
            [
                'check_in_time' => now()->format('H:i:s'),
                'latitude_in' => $latitude,
                'longitude_in' => $longitude,
                'check_in_ip' => request()->ip(),
                'check_in_note' => $note,
                'is_weekend' => $today->isWeekend(),
            ]
        );

        if ($attendance->wasRecentlyCreated) {
            $attendance->updateStatus();
        }

        return $attendance;
    }

    /**
     * Update today's attendance for check-out.
     */
    public function checkOut($latitude = null, $longitude = null, $note = null)
    {
        $this->update([
            'check_out_time' => now()->format('H:i:s'),
            'latitude_out' => $latitude,
            'longitude_out' => $longitude,
            'check_out_ip' => request()->ip(),
            'check_out_note' => $note,
            'total_hours' => $this->calculateWorkingHours(),
            'overtime_hours' => $this->calculateOvertimeHours(),
        ]);

        $this->updateStatus();
        return $this;
    }
}