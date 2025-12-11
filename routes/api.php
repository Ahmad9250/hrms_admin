<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\Api\SalaryController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\LeaveTypeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    // Authentication routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    
    // Dashboard routes
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/charts', [DashboardController::class, 'charts']);
    
    // Employee routes
    Route::get('/employees/statistics', [EmployeeController::class, 'statistics']);
    Route::apiResource('employees', EmployeeController::class);
    
    // Department routes
    Route::apiResource('departments', DepartmentController::class);
    Route::get('/departments/{department}/employees', [DepartmentController::class, 'employees']);
    
    // Designation routes
    Route::apiResource('designations', DesignationController::class);
    Route::get('/departments/{department}/designations', [DesignationController::class, 'byDepartment']);
    
    // Attendance routes
    Route::prefix('attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index']);
        Route::post('/punch-in', [AttendanceController::class, 'punchIn']);
        Route::post('/punch-out', [AttendanceController::class, 'punchOut']);
        Route::get('/my-attendance', [AttendanceController::class, 'myAttendance']);
        Route::get('/statistics', [AttendanceController::class, 'statistics']);
    });
    
    // Leave Management routes
    Route::prefix('leaves')->group(function () {
        // Leave Types
        Route::get('/types', [LeaveController::class, 'getLeaveTypes']);
        Route::get('/balances', [LeaveController::class, 'getLeaveBalances']);
        
        // Leave Applications
        Route::get('/my-applications', [LeaveController::class, 'getMyLeaveApplications']);
        Route::post('/apply', [LeaveController::class, 'applyForLeave']);
        Route::delete('/applications/{leaveApplication}/cancel', [LeaveController::class, 'cancelLeave']);
        
        // Leave Approvals (Manager/HR)
        Route::get('/pending-approvals', [LeaveController::class, 'getPendingApprovals']);
        Route::put('/applications/{leaveApplication}/approve', [LeaveController::class, 'approveLeave']);
        Route::put('/applications/{leaveApplication}/reject', [LeaveController::class, 'rejectLeave']);
        
        // Leave Calendar & Statistics
        Route::get('/calendar', [LeaveController::class, 'getLeaveCalendar']);
        Route::get('/statistics', [LeaveController::class, 'getLeaveStatistics']);
    });
    
    // Leave Types Management (Admin/HR only)
    Route::middleware(['permission:manage leave types'])->prefix('leave-types')->group(function () {
        Route::get('/', [LeaveTypeController::class, 'index']);
        Route::post('/', [LeaveTypeController::class, 'store']);
        Route::get('/{leaveType}', [LeaveTypeController::class, 'show']);
        Route::put('/{leaveType}', [LeaveTypeController::class, 'update']);
        Route::delete('/{leaveType}', [LeaveTypeController::class, 'destroy']);
        Route::put('/{leaveType}/toggle-status', [LeaveTypeController::class, 'toggleStatus']);
        Route::post('/initialize-yearly-balances', [LeaveTypeController::class, 'initializeYearlyBalances']);
        Route::get('/balance-summary', [LeaveTypeController::class, 'getBalanceSummary']);
    });
    
    // Payroll & Salary Management routes
    Route::prefix('payroll')->group(function () {
        // Salary Management
        Route::get('/salaries', [SalaryController::class, 'index']);
        Route::post('/salaries', [SalaryController::class, 'store']);
        Route::get('/salaries/{salary}', [SalaryController::class, 'show']);
        Route::put('/salaries/{salary}', [SalaryController::class, 'update']);
        Route::delete('/salaries/{salary}', [SalaryController::class, 'destroy']);
        Route::post('/salaries/bulk-update', [SalaryController::class, 'bulkUpdate']);
        
        // Employee Salary Information
        Route::get('/employees/{employee}/salary', [SalaryController::class, 'getEmployeeSalary']);
        Route::post('/employees/{employee}/salary', [SalaryController::class, 'createEmployeeSalary']);
        Route::put('/employees/{employee}/salary', [SalaryController::class, 'updateEmployeeSalary']);
        
        // Payroll Batch Management
        Route::get('/batches', [PayrollController::class, 'index']);
        Route::post('/batches', [PayrollController::class, 'store']);
        Route::get('/batches/{batch}', [PayrollController::class, 'show']);
        Route::put('/batches/{batch}', [PayrollController::class, 'update']);
        Route::delete('/batches/{batch}', [PayrollController::class, 'destroy']);
        Route::post('/batches/{batch}/process', [PayrollController::class, 'processBatch']);
        Route::post('/batches/{batch}/approve', [PayrollController::class, 'approveBatch']);
        Route::post('/batches/{batch}/reject', [PayrollController::class, 'rejectBatch']);
        
        // Payslip Management
        Route::get('/payslips', [PayrollController::class, 'getPayslips']);
        Route::get('/payslips/{payslip}', [PayrollController::class, 'getPayslip']);
        Route::get('/payslips/{payslip}/download', [PayrollController::class, 'downloadPayslip']);
        Route::get('/employees/{employee}/payslips', [PayrollController::class, 'getEmployeePayslips']);
        Route::get('/my-payslips', [PayrollController::class, 'myPayslips']);
        
        // Payroll Statistics & Reports
        Route::get('/statistics', [PayrollController::class, 'getStatistics']);
        Route::get('/reports/summary', [PayrollController::class, 'getSummaryReport']);
        Route::get('/reports/employee/{employee}', [PayrollController::class, 'getEmployeeReport']);
        
        // Legacy payroll endpoints
        Route::post('/generate', [PayrollController::class, 'generate']);
    });
    
    // TODO: Create these controllers when needed
    // Notification routes
    // Route::prefix('notifications')->group(function () {
    //     Route::get('/', [NotificationController::class, 'index']);
    //     Route::put('/{notification}/mark-as-read', [NotificationController::class, 'markAsRead']);
    //     Route::put('/mark-all-as-read', [NotificationController::class, 'markAllAsRead']);
    // });
    
    // Profile routes
    // Route::prefix('profile')->group(function () {
    //     Route::get('/', [ProfileController::class, 'show']);
    //     Route::put('/', [ProfileController::class, 'update']);
    //     Route::post('/avatar', [ProfileController::class, 'uploadAvatar']);
    //     Route::put('/password', [ProfileController::class, 'updatePassword']);
    // });
    
    // Admin only routes
    // Route::middleware(['role:admin'])->prefix('admin')->group(function () {
    //     Route::get('/users', [UserController::class, 'index']);
    //     Route::post('/users', [UserController::class, 'store']);
    //     Route::put('/users/{user}', [UserController::class, 'update']);
    //     Route::delete('/users/{user}', [UserController::class, 'destroy']);
    //     Route::get('/activity-logs', [ActivityLogController::class, 'index']);
    //     Route::get('/system-settings', [SettingsController::class, 'index']);
    //     Route::put('/system-settings', [SettingsController::class, 'update']);
    // });
});