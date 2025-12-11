<?php

namespace App\Http\Controllers;

use App\Models\PayrollBatch;
use App\Models\EmployeeSalary;
use App\Models\Payslip;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'overview');
        
        // Common data for all tabs
        $monthlyPayroll = Payslip::whereMonth('created_at', now()->month)
                                ->whereYear('created_at', now()->year)
                                ->sum('net_pay');
        
        $processedPayslips = Payslip::whereMonth('created_at', now()->month)
                                   ->whereYear('created_at', now()->year)
                                   ->count();
        
        $pendingApprovals = PayrollBatch::where('status', 'pending')->count();
        
        $recentBatches = PayrollBatch::latest()->limit(5)->get();
        
        return view('payroll.index', compact(
            'tab',
            'monthlyPayroll',
            'processedPayslips', 
            'pendingApprovals',
            'recentBatches'
        ));
    }

    public function createBatch()
    {
        return view('payroll.create-batch');
    }

    public function storeBatch(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
        ]);

        $batch = PayrollBatch::create([
            'name' => $request->name,
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'status' => 'draft',
            'created_by' => auth()->id(),
            'total_amount' => 0,
        ]);

        return redirect()->route('payroll.index', ['tab' => 'batches'])
                        ->with('success', 'Payroll batch created successfully.');
    }

    public function createSalary()
    {
        $employees = Employee::all();
        return view('payroll.create-salary', compact('employees'));
    }

    public function storeSalary(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'basic_salary' => 'required|numeric|min:0',
            'house_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
            'medical_allowance' => 'nullable|numeric|min:0',
            'effective_date' => 'required|date',
        ]);

        EmployeeSalary::create($request->all());

        return redirect()->route('payroll.index', ['tab' => 'salaries'])
                        ->with('success', 'Employee salary record created successfully.');
    }
}