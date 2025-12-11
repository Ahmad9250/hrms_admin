<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveApplicationApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'leave_application_id',
        'approver_id',
        'level',
        'status',
        'comments',
        'action_taken_at'
    ];

    protected $casts = [
        'action_taken_at' => 'datetime',
    ];

    // Relationships
    public function leaveApplication()
    {
        return $this->belongsTo(LeaveApplication::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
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

    public function scopeForLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    // Methods
    public function approve($comments = null)
    {
        $this->update([
            'status' => 'approved',
            'comments' => $comments,
            'action_taken_at' => now(),
        ]);
    }

    public function reject($comments = null)
    {
        $this->update([
            'status' => 'rejected',
            'comments' => $comments,
            'action_taken_at' => now(),
        ]);
    }
}