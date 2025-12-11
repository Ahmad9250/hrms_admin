<?php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\EmployeeLeaveBalance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class LeaveController extends Controller
{
    /**
     * Get leave types available for the authenticated employee
     */
    public function getLeaveTypes()
    {
        $employee = auth()->user()->employee;
        
        if (!$employee) {
            return response()->json(['message' => 'Employee profile not found'], 404);
        }

        $leaveTypes = LeaveType::active()
            ->get()
            ->filter(function ($leaveType) use ($employee) {
                return $leaveType->isApplicableForEmployee($employee);
            })
            ->values();

        return response()->json($leaveTypes);
    }

    /**
     * Get leave balances for the authenticated employee
     */
    public function getLeaveBalances(Request $request)
    {
        $employee = auth()->user()->employee;
        $year = $request->get('year', now()->year);

        if (!$employee) {
            return response()->json(['message' => 'Employee profile not found'], 404);
        }

        // Initialize leave balances if not exists
        EmployeeLeaveBalance::initializeForEmployee($employee, $year);

        $balances = $employee->leaveBalances()
            ->forYear($year)
            ->with('leaveType')
            ->get()
            ->map(function ($balance) {
                return [
                    'id' => $balance->id,
                    'leave_type' => $balance->leaveType->name,
                    'leave_type_code' => $balance->leaveType->code,
                    'allocated_days' => $balance->allocated_days,
                    'used_days' => $balance->used_days,
                    'pending_days' => $balance->pending_days,
                    'carried_forward_days' => $balance->carried_forward_days,
                    'available_days' => $balance->available_days,
                ];
            });

        return response()->json($balances);
    }

    /**
     * Get leave applications for the authenticated employee
     */
    public function getMyLeaveApplications(Request $request)
    {
        $employee = auth()->user()->employee;
        
        if (!$employee) {
            return response()->json(['message' => 'Employee profile not found'], 404);
        }

        $query = $employee->leaveApplications()
            ->with(['leaveType', 'approvedBy', 'rejectedBy'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('from_date') && $request->has('to_date')) {
            $query->forDateRange($request->from_date, $request->to_date);
        }

        $applications = $query->paginate($request->get('per_page', 15));

        return response()->json($applications);
    }

    /**
     * Apply for leave
     */
    public function applyForLeave(Request $request)
    {
        $employee = auth()->user()->employee;
        
        if (!$employee) {
            return response()->json(['message' => 'Employee profile not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'comments' => 'nullable|string|max:500',
            'half_day' => 'boolean',
            'half_day_type' => 'required_if:half_day,true|in:first_half,second_half',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $leaveType = LeaveType::find($request->leave_type_id);
        
        if (!$leaveType->isApplicableForEmployee($employee)) {
            return response()->json(['message' => 'This leave type is not applicable for you'], 403);
        }

        try {
            DB::beginTransaction();

            // Create leave application instance to calculate days
            $leaveApplication = new LeaveApplication([
                'employee_id' => $employee->id,
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'half_day' => $request->boolean('half_day'),
                'half_day_type' => $request->half_day_type,
            ]);

            $totalDays = $leaveApplication->calculateTotalDays();

            // Check if enough leave balance
            $balance = EmployeeLeaveBalance::where([
                'employee_id' => $employee->id,
                'leave_type_id' => $request->leave_type_id,
                'year' => Carbon::parse($request->start_date)->year,
            ])->first();

            if (!$balance) {
                EmployeeLeaveBalance::initializeForEmployee($employee, Carbon::parse($request->start_date)->year);
                $balance = EmployeeLeaveBalance::where([
                    'employee_id' => $employee->id,
                    'leave_type_id' => $request->leave_type_id,
                    'year' => Carbon::parse($request->start_date)->year,
                ])->first();
            }

            if (!$balance->canApplyForLeave($totalDays)) {
                return response()->json(['message' => 'Insufficient leave balance'], 400);
            }

            // Check for conflicts
            if ($leaveApplication->hasConflict()) {
                return response()->json(['message' => 'You have overlapping leave applications'], 400);
            }

            // Check maximum consecutive days
            if ($leaveType->max_consecutive_days && $totalDays > $leaveType->max_consecutive_days) {
                return response()->json([
                    'message' => "Maximum consecutive days allowed: {$leaveType->max_consecutive_days}"
                ], 400);
            }

            // Check minimum notice period
            $daysDifference = Carbon::parse($request->start_date)->diffInDays(now());
            if ($daysDifference < $leaveType->min_days_notice) {
                return response()->json([
                    'message' => "Minimum {$leaveType->min_days_notice} days notice required"
                ], 400);
            }

            // Handle file uploads
            $attachments = [];
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('leave_attachments', $filename, 'public');
                    $attachments[] = $path;
                }
            }

            // Determine who to apply to based on leave type requirements
            $appliedTo = $this->determineApprover($employee, $leaveType);

            // Create leave application
            $leaveApplication = LeaveApplication::create([
                'employee_id' => $employee->id,
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_days' => $totalDays,
                'reason' => $request->reason,
                'comments' => $request->comments,
                'applied_to' => $appliedTo?->id,
                'attachments' => $attachments,
                'emergency_contact_name' => $request->emergency_contact_name,
                'emergency_contact_phone' => $request->emergency_contact_phone,
                'half_day' => $request->boolean('half_day'),
                'half_day_type' => $request->half_day_type,
            ]);

            DB::commit();

            // Load relationships for response
            $leaveApplication->load(['leaveType', 'appliedTo']);

            return response()->json([
                'message' => 'Leave application submitted successfully',
                'leave_application' => $leaveApplication
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Failed to submit leave application'], 500);
        }
    }

    /**
     * Get pending leave applications for approval (managers/HR)
     */
    public function getPendingApprovals(Request $request)
    {
        $user = auth()->user();
        
        // Check if user can approve leaves
        if (!$user->can('approve leaves')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $query = LeaveApplication::with(['employee.user', 'leaveType'])
            ->pending();

        // If user is a manager, show only their subordinates' applications
        if ($user->hasRole('manager')) {
            $subordinateIds = $user->employee?->subordinates()->pluck('id') ?? collect();
            $query->whereIn('employee_id', $subordinateIds);
        }

        // If applied_to is set, filter by that
        if ($request->has('applied_to_me')) {
            $query->where('applied_to', $user->id);
        }

        $applications = $query->orderBy('created_at', 'asc')
            ->paginate($request->get('per_page', 15));

        return response()->json($applications);
    }

    /**
     * Approve leave application
     */
    public function approveLeave(Request $request, LeaveApplication $leaveApplication)
    {
        $user = auth()->user();
        
        if (!$user->can('approve leaves')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($leaveApplication->status !== 'pending') {
            return response()->json(['message' => 'Leave application is not pending'], 400);
        }

        $validator = Validator::make($request->all(), [
            'comments' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $leaveApplication->approve($user, $request->comments);

            return response()->json([
                'message' => 'Leave application approved successfully',
                'leave_application' => $leaveApplication->fresh(['leaveType', 'employee.user', 'approvedBy'])
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to approve leave application'], 500);
        }
    }

    /**
     * Reject leave application
     */
    public function rejectLeave(Request $request, LeaveApplication $leaveApplication)
    {
        $user = auth()->user();
        
        if (!$user->can('approve leaves')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($leaveApplication->status !== 'pending') {
            return response()->json(['message' => 'Leave application is not pending'], 400);
        }

        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $leaveApplication->reject($user, $request->reason);

            return response()->json([
                'message' => 'Leave application rejected successfully',
                'leave_application' => $leaveApplication->fresh(['leaveType', 'employee.user', 'rejectedBy'])
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to reject leave application'], 500);
        }
    }

    /**
     * Cancel leave application
     */
    public function cancelLeave(LeaveApplication $leaveApplication)
    {
        $user = auth()->user();
        
        // Only the applicant can cancel their own leave
        if ($leaveApplication->employee->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$leaveApplication->is_cancellable) {
            return response()->json(['message' => 'Leave application cannot be cancelled'], 400);
        }

        try {
            $leaveApplication->cancel();

            return response()->json([
                'message' => 'Leave application cancelled successfully',
                'leave_application' => $leaveApplication->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to cancel leave application'], 500);
        }
    }

    /**
     * Get leave calendar/schedule
     */
    public function getLeaveCalendar(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month');
        
        $query = LeaveApplication::with(['employee.user', 'leaveType'])
            ->approved()
            ->whereYear('start_date', $year);

        if ($month) {
            $query->whereMonth('start_date', $month);
        }

        $leaves = $query->get()->map(function ($leave) {
            return [
                'id' => $leave->id,
                'employee_name' => $leave->employee->user->name,
                'leave_type' => $leave->leaveType->name,
                'start_date' => $leave->start_date->format('Y-m-d'),
                'end_date' => $leave->end_date->format('Y-m-d'),
                'total_days' => $leave->total_days,
                'half_day' => $leave->half_day,
                'half_day_type' => $leave->half_day_type,
            ];
        });

        return response()->json($leaves);
    }

    /**
     * Get leave statistics
     */
    public function getLeaveStatistics(Request $request)
    {
        $year = $request->get('year', now()->year);
        $employeeId = $request->get('employee_id');

        $query = LeaveApplication::whereYear('start_date', $year);

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        } else if (!auth()->user()->can('view all leaves')) {
            // If not admin/HR, show only own statistics
            $query->where('employee_id', auth()->user()->employee?->id);
        }

        $statistics = [
            'total_applications' => $query->count(),
            'pending_applications' => (clone $query)->pending()->count(),
            'approved_applications' => (clone $query)->approved()->count(),
            'rejected_applications' => (clone $query)->rejected()->count(),
            'cancelled_applications' => (clone $query)->cancelled()->count(),
            'total_days_taken' => (clone $query)->approved()->sum('total_days'),
        ];

        // Get statistics by leave type
        $leaveTypeStats = (clone $query)->approved()
            ->join('leave_types', 'leave_applications.leave_type_id', '=', 'leave_types.id')
            ->groupBy('leave_types.name')
            ->selectRaw('leave_types.name, SUM(leave_applications.total_days) as total_days')
            ->get();

        $statistics['by_leave_type'] = $leaveTypeStats;

        return response()->json($statistics);
    }

    /**
     * Determine the appropriate approver based on leave type and employee hierarchy
     */
    private function determineApprover(Employee $employee, LeaveType $leaveType)
    {
        return match($leaveType->approval_required) {
            'manager' => $employee->manager,
            'hr' => \App\Models\User::role('hr')->first(),
            'admin' => \App\Models\User::role('admin')->first(),
            default => null,
        };
    }
}