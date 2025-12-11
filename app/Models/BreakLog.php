<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BreakLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'attendance_id',
        'break_start',
        'break_end',
        'break_type',
        'reason',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'break_start' => 'datetime:H:i',
            'break_end' => 'datetime:H:i',
        ];
    }

    /**
     * Get the attendance record that owns the break log.
     */
    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    /**
     * Calculate break duration in minutes.
     */
    public function getDurationInMinutes(): int
    {
        if (!$this->break_end) {
            return 0;
        }

        $start = Carbon::parse($this->break_start);
        $end = Carbon::parse($this->break_end);

        return $end->diffInMinutes($start);
    }

    /**
     * Get formatted duration.
     */
    public function getFormattedDurationAttribute(): string
    {
        $minutes = $this->getDurationInMinutes();
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        return sprintf('%d:%02d', $hours, $mins);
    }

    /**
     * Check if break is currently active.
     */
    public function isActive(): bool
    {
        return !$this->break_end;
    }

    /**
     * End the break.
     */
    public function endBreak()
    {
        $this->update(['break_end' => now()->format('H:i:s')]);
        
        // Update total break hours in attendance
        $totalBreakMinutes = $this->attendance->breakLogs()->sum(function ($breakLog) {
            return $breakLog->getDurationInMinutes();
        });
        
        $this->attendance->update(['break_hours' => $totalBreakMinutes]);
        
        return $this;
    }
}