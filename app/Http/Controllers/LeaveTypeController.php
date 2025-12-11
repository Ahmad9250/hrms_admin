<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use App\Models\EmployeeLeaveBalance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of leave types
     */
    public function index()
    {
        $leaveTypes = LeaveType::orderBy('name')
            ->paginate(15);

        return response()->json($leaveTypes);
    }

    /**
     * Store a newly created leave type
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('manage leave types')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:leave_types',
            'code' => 'required|string|max:20|unique:leave_types',
            'description' => 'nullable|string|max:500',
            'max_days_per_year' => 'required|integer|min:1|max:365',
            'max_consecutive_days' => 'nullable|integer|min:1',
            'min_days_notice' => 'required|integer|min:0|max:30',
            'is_paid' => 'boolean',
            'is_active' => 'boolean',
            'applicable_genders' => 'nullable|array',
            'applicable_genders.*' => 'in:male,female,all',
            'min_service_months' => 'required|integer|min:0',
            'carry_forward' => 'boolean',
            'carry_forward_max_days' => 'nullable|integer|min:0',
            'approval_required' => 'required|in:none,manager,hr,admin',
            'conditions' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $leaveType = LeaveType::create($request->all());

            // Initialize leave balances for all eligible employees
            $this->initializeLeaveBalancesForAllEmployees($leaveType);

            return response()->json([
                'message' => 'Leave type created successfully',
                'leave_type' => $leaveType
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to create leave type'], 500);
        }
    }

    /**
     * Display the specified leave type
     */
    public function show(LeaveType $leaveType)
    {
        return response()->json($leaveType);
    }

    /**
     * Update the specified leave type
     */
    public function update(Request $request, LeaveType $leaveType)
    {
        if (!auth()->user()->can('manage leave types')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:leave_types,name,' . $leaveType->id,
            'code' => 'required|string|max:20|unique:leave_types,code,' . $leaveType->id,
            'description' => 'nullable|string|max:500',
            'max_days_per_year' => 'required|integer|min:1|max:365',
            'max_consecutive_days' => 'nullable|integer|min:1',
            'min_days_notice' => 'required|integer|min:0|max:30',
            'is_paid' => 'boolean',
            'is_active' => 'boolean',
            'applicable_genders' => 'nullable|array',
            'applicable_genders.*' => 'in:male,female,all',
            'min_service_months' => 'required|integer|min:0',
            'carry_forward' => 'boolean',
            'carry_forward_max_days' => 'nullable|integer|min:0',
            'approval_required' => 'required|in:none,manager,hr,admin',
            'conditions' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $leaveType->update($request->all());

            // If max_days_per_year changed, update existing balances
            if ($request->has('max_days_per_year')) {
                $this->updateExistingLeaveBalances($leaveType);
            }

            return response()->json([
                'message' => 'Leave type updated successfully',
                'leave_type' => $leaveType->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update leave type'], 500);
        }
    }

    /**
     * Remove the specified leave type
     */
    public function destroy(LeaveType $leaveType)
    {
        if (!auth()->user()->can('manage leave types')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check if leave type has any applications
        if ($leaveType->leaveApplications()->exists()) {
            return response()->json([
                'message' => 'Cannot delete leave type with existing applications'
            ], 400);
        }

        try {
            $leaveType->delete();

            return response()->json([
                'message' => 'Leave type deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete leave type'], 500);
        }
    }

    /**
     * Toggle leave type status
     */
    public function toggleStatus(LeaveType $leaveType)
    {
        if (!auth()->user()->can('manage leave types')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $leaveType->update(['is_active' => !$leaveType->is_active]);

        $status = $leaveType->is_active ? 'activated' : 'deactivated';

        return response()->json([
            'message' => "Leave type {$status} successfully",
            'leave_type' => $leaveType
        ]);
    }

    /**
     * Initialize leave balances for a new year
     */
    public function initializeYearlyBalances(Request $request)
    {
        if (!auth()->user()->can('manage leave types')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'year' => 'required|integer|min:2020|max:2099',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $year = $request->year;

        try {
            DB::beginTransaction();

            $employees = Employee::with('user')->where('status', 'active')->get();
            $leaveTypes = LeaveType::active()->get();

            $initializedCount = 0;

            foreach ($employees as $employee) {
                foreach ($leaveTypes as $leaveType) {
                    if ($leaveType->isApplicableForEmployee($employee)) {
                        // Check if balance already exists
                        $existingBalance = EmployeeLeaveBalance::where([
                            'employee_id' => $employee->id,
                            'leave_type_id' => $leaveType->id,
                            'year' => $year,
                        ])->first();

                        if (!$existingBalance) {
                            // Calculate carried forward days if applicable
                            $carriedForwardDays = 0;
                            if ($leaveType->carry_forward) {
                                $prevYearBalance = EmployeeLeaveBalance::where([
                                    'employee_id' => $employee->id,
                                    'leave_type_id' => $leaveType->id,
                                    'year' => $year - 1,
                                ])->first();

                                if ($prevYearBalance) {
                                    $availableToCarry = $prevYearBalance->available_days;
                                    $maxCarryForward = $leaveType->carry_forward_max_days ?? $availableToCarry;
                                    $carriedForwardDays = min($availableToCarry, $maxCarryForward);
                                }
                            }

                            EmployeeLeaveBalance::create([
                                'employee_id' => $employee->id,
                                'leave_type_id' => $leaveType->id,
                                'year' => $year,
                                'allocated_days' => $leaveType->max_days_per_year,
                                'used_days' => 0,
                                'pending_days' => 0,
                                'carried_forward_days' => $carriedForwardDays,
                            ]);

                            $initializedCount++;
                        }
                    }
                }
            }

            DB::commit();

            return response()->json([
                'message' => "Successfully initialized {$initializedCount} leave balances for year {$year}",
                'initialized_count' => $initializedCount
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Failed to initialize yearly balances'], 500);
        }
    }

    /**
     * Get leave balance summary
     */
    public function getBalanceSummary(Request $request)
    {
        $year = $request->get('year', now()->year);

        $summary = EmployeeLeaveBalance::with(['employee.user', 'leaveType'])
            ->forYear($year)
            ->get()
            ->groupBy('leave_type.name')
            ->map(function ($balances, $leaveTypeName) {
                return [
                    'leave_type' => $leaveTypeName,
                    'total_allocated' => $balances->sum('allocated_days'),
                    'total_used' => $balances->sum('used_days'),
                    'total_pending' => $balances->sum('pending_days'),
                    'total_available' => $balances->sum('available_days'),
                    'employees_count' => $balances->count(),
                ];
            })
            ->values();

        return response()->json($summary);
    }

    /**
     * Initialize leave balances for all employees for a new leave type
     */
    private function initializeLeaveBalancesForAllEmployees(LeaveType $leaveType)
    {
        $currentYear = now()->year;
        $employees = Employee::where('status', 'active')->get();

        foreach ($employees as $employee) {
            if ($leaveType->isApplicableForEmployee($employee)) {
                EmployeeLeaveBalance::firstOrCreate([
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveType->id,
                    'year' => $currentYear,
                ], [
                    'allocated_days' => $leaveType->max_days_per_year,
                    'used_days' => 0,
                    'pending_days' => 0,
                    'carried_forward_days' => 0,
                ]);
            }
        }
    }

    /**
     * Update existing leave balances when max_days_per_year changes
     */
    private function updateExistingLeaveBalances(LeaveType $leaveType)
    {
        $currentYear = now()->year;
        
        EmployeeLeaveBalance::where('leave_type_id', $leaveType->id)
            ->where('year', $currentYear)
            ->update(['allocated_days' => $leaveType->max_days_per_year]);
    }
}