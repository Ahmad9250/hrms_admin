<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmployeeSalary;
use App\Models\PayrollBatch;
use App\Models\Payslip;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayrollController extends Controller
{
    /**
     * Get payroll dashboard data
     */
    public function dashboard(Request $request)
    {
        $currentMonth = Carbon::now();
        $lastMonth = Carbon::now()->subMonth();

        $stats = [
            'current_month_payroll' => PayrollBatch::forPeriod(
                $currentMonth->startOfMonth(), 
                $currentMonth->endOfMonth()
            )->sum('total_net_pay'),
            
            'last_month_payroll' => PayrollBatch::forPeriod(
                $lastMonth->startOfMonth(), 
                $lastMonth->endOfMonth()
            )->sum('total_net_pay'),
            
            'total_employees_with_salary' => EmployeeSalary::active()->count(),
            'pending_payroll_batches' => PayrollBatch::where('status', 'draft')->count(),
            'processed_payroll_batches' => PayrollBatch::where('status', 'completed')->count(),
            
            'recent_payslips' => Payslip::with(['employee', 'payrollBatch'])
                ->latest()
                ->limit(5)
                ->get(),
                
            'payroll_trend' => PayrollBatch::completed()
                ->select(
                    DB::raw('DATE_FORMAT(pay_date, "%Y-%m") as month'),
                    DB::raw('SUM(total_net_pay) as total')
                )
                ->groupBy('month')
                ->orderBy('month', 'desc')
                ->limit(6)
                ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get all payroll batches
     */
    public function batches(Request $request)
    {
        $query = PayrollBatch::with(['processedBy', 'approvedBy']);

        // Search
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('pay_date', [
                $request->get('start_date'),
                $request->get('end_date')
            ]);
        }

        $batches = $query->orderBy('created_at', 'desc')
                        ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $batches
        ]);
    }

    /**
     * Create a new payroll batch
     */
    public function createBatch(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'pay_period_start' => 'required|date',
            'pay_period_end' => 'required|date|after:pay_period_start',
            'pay_date' => 'required|date|after_or_equal:pay_period_end',
        ]);

        $batchNumber = 'PB-' . Carbon::now()->format('Ym') . '-' . 
                      str_pad(PayrollBatch::count() + 1, 4, '0', STR_PAD_LEFT);

        $batch = PayrollBatch::create([
            'batch_number' => $batchNumber,
            'title' => $request->title,
            'description' => $request->description,
            'pay_period_start' => $request->pay_period_start,
            'pay_period_end' => $request->pay_period_end,
            'pay_date' => $request->pay_date,
            'status' => 'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payroll batch created successfully',
            'data' => $batch
        ], 201);
    }

    /**
     * Process payroll batch (generate payslips)
     */
    public function processBatch(Request $request, PayrollBatch $batch)
    {
        if (!$batch->canBeProcessed()) {
            return response()->json([
                'success' => false,
                'message' => 'Batch cannot be processed in current status'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $batch->markAsProcessing();

            // Get active employees with salaries
            $employees = Employee::with(['salary' => function ($query) use ($batch) {
                $query->active()->effectiveOn($batch->pay_period_start);
            }])
            ->whereHas('salary', function ($query) use ($batch) {
                $query->active()->effectiveOn($batch->pay_period_start);
            })
            ->get();

            foreach ($employees as $employee) {
                $salary = $employee->salary;
                
                // Generate payslip
                $payslipNumber = Payslip::generatePayslipNumber($employee->id, $batch->pay_date);
                
                $payslip = Payslip::create([
                    'payslip_number' => $payslipNumber,
                    'employee_id' => $employee->id,
                    'payroll_batch_id' => $batch->id,
                    'employee_salary_id' => $salary->id,
                    'pay_period_start' => $batch->pay_period_start,
                    'pay_period_end' => $batch->pay_period_end,
                    'pay_date' => $batch->pay_date,
                    
                    // Copy salary data
                    'base_salary' => $salary->base_salary,
                    'house_allowance' => $salary->house_allowance,
                    'transport_allowance' => $salary->transport_allowance,
                    'meal_allowance' => $salary->meal_allowance,
                    'medical_allowance' => $salary->medical_allowance,
                    'other_allowances' => $salary->other_allowances,
                    
                    // Calculate deductions
                    'income_tax' => ($salary->gross_salary * $salary->tax_rate) / 100,
                    'pension_contribution' => $salary->pension_contribution,
                    'insurance_deduction' => $salary->insurance_deduction,
                    'other_deductions' => $salary->other_deductions,
                    
                    // Set defaults for attendance-based fields
                    'days_worked' => 22, // Default work days
                    'days_absent' => 0,
                    'late_days' => 0,
                    
                    'status' => 'generated',
                ]);

                // Calculate totals
                $payslip->calculateTotals();
            }

            // Update batch totals
            $batch->calculateTotals();
            $batch->markAsCompleted();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payroll batch processed successfully',
                'data' => $batch->fresh(['payslips'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error processing payroll batch: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get payslips for a batch
     */
    public function batchPayslips(PayrollBatch $batch)
    {
        $payslips = $batch->payslips()
                          ->with('employee')
                          ->orderBy('created_at', 'desc')
                          ->get();

        return response()->json([
            'success' => true,
            'data' => $payslips
        ]);
    }

    /**
     * Get employee payslips
     */
    public function employeePayslips(Request $request, $employeeId)
    {
        $query = Payslip::with(['payrollBatch', 'employee'])
                        ->forEmployee($employeeId)
                        ->generated();

        // Filter by year
        if ($request->has('year')) {
            $year = $request->get('year');
            $query->whereYear('pay_date', $year);
        }

        // Filter by month
        if ($request->has('month')) {
            $month = $request->get('month');
            $query->whereMonth('pay_date', $month);
        }

        $payslips = $query->orderBy('pay_date', 'desc')
                         ->paginate($request->get('per_page', 12));

        return response()->json([
            'success' => true,
            'data' => $payslips
        ]);
    }

    /**
     * Get specific payslip details
     */
    public function payslipDetails(Payslip $payslip)
    {
        $payslip->load(['employee', 'payrollBatch', 'employeeSalary']);
        
        // Mark as viewed if sent
        if ($payslip->status === 'sent') {
            $payslip->markAsViewed();
        }

        return response()->json([
            'success' => true,
            'data' => $payslip
        ]);
    }
}
