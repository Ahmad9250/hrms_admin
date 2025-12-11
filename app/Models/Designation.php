<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Designation extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'code',
        'description',
        'department_id',
        'min_salary',
        'max_salary',
        'level',
        'status',
        'responsibilities',
        'requirements',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'min_salary' => 'decimal:2',
            'max_salary' => 'decimal:2',
            'responsibilities' => 'array',
            'requirements' => 'array',
        ];
    }

    /**
     * Activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'code', 'status', 'min_salary', 'max_salary'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the department that this designation belongs to.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the employees with this designation.
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Get the active employees with this designation.
     */
    public function activeEmployees()
    {
        return $this->hasMany(Employee::class)->where('status', 'active');
    }

    /**
     * Get the count of employees with this designation.
     */
    public function getEmployeeCountAttribute(): int
    {
        return $this->employees()->count();
    }

    /**
     * Get the count of active employees with this designation.
     */
    public function getActiveEmployeeCountAttribute(): int
    {
        return $this->activeEmployees()->count();
    }

    /**
     * Get the salary range as a formatted string.
     */
    public function getSalaryRangeAttribute(): string
    {
        if ($this->min_salary && $this->max_salary) {
            return '$' . number_format($this->min_salary) . ' - $' . number_format($this->max_salary);
        } elseif ($this->min_salary) {
            return 'From $' . number_format($this->min_salary);
        } elseif ($this->max_salary) {
            return 'Up to $' . number_format($this->max_salary);
        }
        
        return 'Not specified';
    }

    /**
     * Check if designation is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if salary is within range.
     */
    public function isSalaryInRange(float $salary): bool
    {
        $minCheck = !$this->min_salary || $salary >= $this->min_salary;
        $maxCheck = !$this->max_salary || $salary <= $this->max_salary;
        
        return $minCheck && $maxCheck;
    }

    /**
     * Scope a query to only include active designations.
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
     * Scope a query to filter by level.
     */
    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    /**
     * Scope a query to order by title.
     */
    public function scopeOrderByTitle($query)
    {
        return $query->orderBy('title');
    }
}