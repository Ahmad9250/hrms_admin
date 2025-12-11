<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class PayrollBatch extends Model
{
    use LogsActivity;

    protected $fillable = [
        'batch_number',
        'title',
        'description',
        'pay_period_start',
        'pay_period_end',
        'pay_date',
        'status',
        'processed_by',
        'processed_at',
        'approved_at',
        'approved_by',
        'total_gross_pay',
        'total_deductions',
        'total_net_pay',
        'employee_count',
        'processing_notes',
        'batch_settings',
    ];

    protected $casts = [
        'pay_period_start' => 'date',
        'pay_period_end' => 'date',
        'pay_date' => 'date',
        'processed_at' => 'datetime',
        'approved_at' => 'datetime',
        'total_gross_pay' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'total_net_pay' => 'decimal:2',
        'processing_notes' => 'array',
        'batch_settings' => 'array',
    ];

    // Relationships
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class);
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeForPeriod($query, $start, $end)
    {
        return $query->where('pay_period_start', '>=', $start)
                    ->where('pay_period_end', '<=', $end);
    }

    // Methods
    public function canBeProcessed(): bool
    {
        return $this->status === 'draft';
    }

    public function canBeApproved(): bool
    {
        return $this->status === 'processing';
    }

    public function markAsProcessing(): void
    {
        $this->update([
            'status' => 'processing',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);
    }

    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
    }

    public function calculateTotals(): void
    {
        $payslips = $this->payslips;
        
        $this->update([
            'total_gross_pay' => $payslips->sum('total_earnings'),
            'total_deductions' => $payslips->sum('total_deductions'),
            'total_net_pay' => $payslips->sum('net_pay'),
            'employee_count' => $payslips->count(),
        ]);
    }

    // Activity log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'total_gross_pay', 'total_net_pay', 'employee_count'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
