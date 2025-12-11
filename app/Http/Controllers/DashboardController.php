<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\PayrollBatch;
use App\Models\Payslip;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get dashboard statistics
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        $monthlyPayroll = Payslip::whereMonth('created_at', now()->month)
                                ->whereYear('created_at', now()->year)
                                ->sum('net_pay');
        $presentToday = Employee::where('status', 'active')->count(); // Simplified for now

        // Get recent payroll batches
        $recentBatches = PayrollBatch::with(['creator'])
                                   ->latest()
                                   ->limit(5)
                                   ->get();

        return view('dashboard', compact(
            'totalEmployees',
            'totalDepartments', 
            'monthlyPayroll',
            'presentToday',
            'recentBatches'
        ));
    }
}