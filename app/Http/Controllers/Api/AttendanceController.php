<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\BreakLog;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Display attendance records.
     */
    public function index(Request $request)
    {
        $this->authorize('view attendance');

        $query = Attendance::with(['employee.user', 'employee.department', 'approvedBy']);

        // Filter by employee (for HR/Admin)
        if ($request->has('employee_id') && $request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->dateRange($request->start_date, $request->end_date);
        } else {
            // Default to current month
            $query->thisMonth();
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->byStatus($request->status);
        }

        // Filter by department (for reporting)
        if ($request->has('department_id') && $request->department_id) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $attendance = $query->orderBy('date', 'desc')
                           ->paginate($request->get('per_page', 15));

        return response()->json([
            'attendance' => $attendance->through(function ($record) {
                return [
                    'id' => $record->id,
                    'employee' => [
                        'id' => $record->employee->id,
                        'employee_id' => $record->employee->employee_id,
                        'name' => $record->employee->user->full_name,
                        'department' => $record->employee->department->name,
                        'avatar_url' => $record->employee->user->avatar_url,
                    ],
                    'date' => $record->date->format('Y-m-d'),
                    'date_formatted' => $record->date->format('M d, Y'),
                    'check_in_time' => $record->check_in_time?->format('H:i'),
                    'check_out_time' => $record->check_out_time?->format('H:i'),
                    'status' => $record->status,
                    'working_hours' => $record->formatted_working_hours,
                    'overtime_hours' => $record->formatted_overtime_hours,
                    'break_hours' => $record->break_hours,
                    'is_holiday' => $record->is_holiday,
                    'is_weekend' => $record->is_weekend,
                    'approved_by' => $record->approvedBy ? [
                        'name' => $record->approvedBy->full_name,
                        'approved_at' => $record->approved_at?->format('M d, Y H:i'),
                    ] : null,
                ];
            }),
            'meta' => [
                'current_page' => $attendance->currentPage(),
                'last_page' => $attendance->lastPage(),
                'per_page' => $attendance->perPage(),
                'total' => $attendance->total(),
            ],
        ]);
    }

    /**
     * Punch in (check-in).
     */
    public function punchIn(Request $request)
    {
        $this->authorize('punch in/out');

        $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'note' => 'nullable|string|max:500',
        ]);

        $employee = Auth::user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Employee profile not found'], 404);
        }

        // Check if already checked in today
        $today = today();
        $existingAttendance = Attendance::where('employee_id', $employee->id)
                                      ->where('date', $today)
                                      ->first();

        if ($existingAttendance && $existingAttendance->check_in_time) {
            return response()->json([
                'message' => 'You have already checked in today',
                'attendance' => [
                    'check_in_time' => $existingAttendance->check_in_time->format('H:i'),
                    'status' => $existingAttendance->status,
                ]
            ], 400);
        }

        $attendance = Attendance::checkIn(
            $employee->id,
            $request->latitude,
            $request->longitude,
            $request->note
        );

        return response()->json([
            'message' => 'Checked in successfully',
            'attendance' => [
                'id' => $attendance->id,
                'date' => $attendance->date->format('Y-m-d'),
                'check_in_time' => $attendance->check_in_time->format('H:i'),
                'status' => $attendance->status,
                'is_late' => $attendance->isLate(),
            ],
        ]);
    }

    /**
     * Punch out (check-out).
     */
    public function punchOut(Request $request)
    {
        $this->authorize('punch in/out');

        $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'note' => 'nullable|string|max:500',
        ]);

        $employee = Auth::user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Employee profile not found'], 404);
        }

        $today = today();
        $attendance = Attendance::where('employee_id', $employee->id)
                                ->where('date', $today)
                                ->first();

        if (!$attendance || !$attendance->check_in_time) {
            return response()->json([
                'message' => 'You must check in first'
            ], 400);
        }

        if ($attendance->check_out_time) {
            return response()->json([
                'message' => 'You have already checked out today',
                'attendance' => [
                    'check_out_time' => $attendance->check_out_time->format('H:i'),
                    'working_hours' => $attendance->formatted_working_hours,
                ]
            ], 400);
        }

        $attendance->checkOut(
            $request->latitude,
            $request->longitude,
            $request->note
        );

        return response()->json([
            'message' => 'Checked out successfully',
            'attendance' => [
                'id' => $attendance->id,
                'check_in_time' => $attendance->check_in_time->format('H:i'),
                'check_out_time' => $attendance->check_out_time->format('H:i'),
                'working_hours' => $attendance->formatted_working_hours,
                'overtime_hours' => $attendance->formatted_overtime_hours,
                'status' => $attendance->status,
            ],
        ]);
    }

    /**
     * Get current user's attendance records.
     */
    public function myAttendance(Request $request)
    {
        $this->authorize('view own attendance');

        $employee = Auth::user()->employee;
        if (!$employee) {
            return response()->json(['message' => 'Employee profile not found'], 404);
        }

        $query = Attendance::where('employee_id', $employee->id);

        // Date range filter
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->dateRange($request->start_date, $request->end_date);
        } else {
            // Default to current month
            $query->thisMonth();
        }

        $attendance = $query->orderBy('date', 'desc')->get();

        // Get today's attendance status
        $todayAttendance = Attendance::where('employee_id', $employee->id)
                                   ->today()
                                   ->first();

        return response()->json([
            'today_status' => $todayAttendance ? [
                'checked_in' => $todayAttendance->check_in_time ? true : false,
                'checked_out' => $todayAttendance->check_out_time ? true : false,
                'check_in_time' => $todayAttendance->check_in_time?->format('H:i'),
                'check_out_time' => $todayAttendance->check_out_time?->format('H:i'),
                'working_hours' => $todayAttendance->formatted_working_hours,
                'status' => $todayAttendance->status,
            ] : [
                'checked_in' => false,
                'checked_out' => false,
            ],
            'attendance_records' => $attendance->map(function ($record) {
                return [
                    'id' => $record->id,
                    'date' => $record->date->format('Y-m-d'),
                    'date_formatted' => $record->date->format('M d, Y'),
                    'day_name' => $record->date->format('l'),
                    'check_in_time' => $record->check_in_time?->format('H:i'),
                    'check_out_time' => $record->check_out_time?->format('H:i'),
                    'working_hours' => $record->formatted_working_hours,
                    'overtime_hours' => $record->formatted_overtime_hours,
                    'status' => $record->status,
                    'is_holiday' => $record->is_holiday,
                    'is_weekend' => $record->is_weekend,
                    'break_logs' => $record->breakLogs->map(function ($breakLog) {
                        return [
                            'type' => $breakLog->break_type,
                            'start' => $breakLog->break_start->format('H:i'),
                            'end' => $breakLog->break_end?->format('H:i'),
                            'duration' => $breakLog->formatted_duration,
                        ];
                    }),
                ];
            }),
        ]);
    }

    /**
     * Get attendance statistics.
     */
    public function statistics(Request $request)
    {
        $this->authorize('view attendance');

        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());

        // Overall stats
        $totalWorkingDays = Carbon::parse($startDate)->diffInWeekdays(Carbon::parse($endDate));
        $totalEmployees = Employee::active()->count();
        
        $attendanceStats = Attendance::dateRange($startDate, $endDate)
            ->selectRaw('
                COUNT(*) as total_records,
                SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent_count,
                SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late_count,
                SUM(CASE WHEN status = "half_day" THEN 1 ELSE 0 END) as half_day_count,
                AVG(total_hours) as avg_working_hours,
                SUM(overtime_hours) as total_overtime_hours
            ')
            ->first();

        // Today's attendance
        $todayStats = Attendance::today()
            ->selectRaw('
                COUNT(*) as checked_in_today,
                SUM(CASE WHEN check_out_time IS NOT NULL THEN 1 ELSE 0 END) as checked_out_today
            ')
            ->first();

        // Department-wise stats
        $departmentStats = Attendance::dateRange($startDate, $endDate)
            ->join('employees', 'attendance.employee_id', '=', 'employees.id')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->selectRaw('
                departments.name as department_name,
                COUNT(*) as total_attendance,
                SUM(CASE WHEN attendance.status = "present" THEN 1 ELSE 0 END) as present_count,
                AVG(attendance.total_hours) as avg_hours
            ')
            ->groupBy('departments.id', 'departments.name')
            ->get();

        return response()->json([
            'statistics' => [
                'total_working_days' => $totalWorkingDays,
                'total_employees' => $totalEmployees,
                'total_records' => $attendanceStats->total_records,
                'present_count' => $attendanceStats->present_count,
                'absent_count' => $attendanceStats->absent_count,
                'late_count' => $attendanceStats->late_count,
                'half_day_count' => $attendanceStats->half_day_count,
                'attendance_rate' => $attendanceStats->total_records > 0 
                    ? round(($attendanceStats->present_count / $attendanceStats->total_records) * 100, 2) 
                    : 0,
                'avg_working_hours' => round($attendanceStats->avg_working_hours / 60, 2), // Convert to hours
                'total_overtime_hours' => round($attendanceStats->total_overtime_hours / 60, 2),
                'today' => [
                    'checked_in' => $todayStats->checked_in_today,
                    'checked_out' => $todayStats->checked_out_today,
                    'attendance_rate' => $totalEmployees > 0 
                        ? round(($todayStats->checked_in_today / $totalEmployees) * 100, 2) 
                        : 0,
                ],
                'by_department' => $departmentStats->map(function ($dept) {
                    return [
                        'department' => $dept->department_name,
                        'total_attendance' => $dept->total_attendance,
                        'present_count' => $dept->present_count,
                        'attendance_rate' => $dept->total_attendance > 0 
                            ? round(($dept->present_count / $dept->total_attendance) * 100, 2) 
                            : 0,
                        'avg_hours' => round($dept->avg_hours / 60, 2),
                    ];
                }),
            ],
        ]);
    }

    /**
     * Start break.
     */
    public function startBreak(Request $request)
    {
        $this->authorize('punch in/out');

        $request->validate([
            'break_type' => 'required|in:lunch,tea,personal,meeting,other',
            'reason' => 'nullable|string|max:255',
        ]);

        $employee = Auth::user()->employee;
        $today = today();
        
        $attendance = Attendance::where('employee_id', $employee->id)
                                ->where('date', $today)
                                ->first();

        if (!$attendance || !$attendance->check_in_time) {
            return response()->json(['message' => 'Please check in first'], 400);
        }

        // Check if there's already an active break
        $activeBreak = $attendance->breakLogs()->whereNull('break_end')->first();
        if ($activeBreak) {
            return response()->json(['message' => 'You already have an active break'], 400);
        }

        $breakLog = BreakLog::create([
            'attendance_id' => $attendance->id,
            'break_start' => now()->format('H:i:s'),
            'break_type' => $request->break_type,
            'reason' => $request->reason,
        ]);

        return response()->json([
            'message' => 'Break started successfully',
            'break_log' => [
                'id' => $breakLog->id,
                'type' => $breakLog->break_type,
                'start_time' => $breakLog->break_start->format('H:i'),
            ],
        ]);
    }

    /**
     * End break.
     */
    public function endBreak(Request $request)
    {
        $this->authorize('punch in/out');

        $employee = Auth::user()->employee;
        $today = today();
        
        $attendance = Attendance::where('employee_id', $employee->id)
                                ->where('date', $today)
                                ->first();

        if (!$attendance) {
            return response()->json(['message' => 'No attendance record found'], 404);
        }

        $activeBreak = $attendance->breakLogs()->whereNull('break_end')->first();
        if (!$activeBreak) {
            return response()->json(['message' => 'No active break found'], 400);
        }

        $activeBreak->endBreak();

        return response()->json([
            'message' => 'Break ended successfully',
            'break_log' => [
                'type' => $activeBreak->break_type,
                'start_time' => $activeBreak->break_start->format('H:i'),
                'end_time' => $activeBreak->break_end->format('H:i'),
                'duration' => $activeBreak->formatted_duration,
            ],
        ]);
    }
}