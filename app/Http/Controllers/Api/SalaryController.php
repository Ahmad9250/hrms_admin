<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmployeeSalary;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SalaryController extends Controller
{
    /**
     * Get all employee salaries
     */
    public function index(Request $request)
    {
        $query = EmployeeSalary::with(['employee']);

        // Search by employee name or employee ID
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        // Filter by department
        if ($request->has('department_id')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department_id', $request->get('department_id'));
            });
        }

        // Filter by salary range
        if ($request->has('min_salary')) {
            $query->where('base_salary', '>=', $request->get('min_salary'));
        }
        if ($request->has('max_salary')) {
            $query->where('base_salary', '<=', $request->get('max_salary'));
        }

        $salaries = $query->orderBy('created_at', 'desc')
                         ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $salaries
        ]);
    }

    /**
     * Store a new employee salary
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'base_salary' => 'required|numeric|min:0',
            'pay_frequency' => 'required|in:monthly,weekly,bi-weekly',
            'currency' => 'required|string|size:3',
            'house_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
            'meal_allowance' => 'nullable|numeric|min:0',
            'medical_allowance' => 'nullable|numeric|min:0',
            'other_allowances' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'pension_contribution' => 'nullable|numeric|min:0',
            'insurance_deduction' => 'nullable|numeric|min:0',
            'other_deductions' => 'nullable|numeric|min:0',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
            'notes' => 'nullable|string',
            'additional_benefits' => 'nullable|array',
        ]);

        // Check if employee already has an active salary
        $existingSalary = EmployeeSalary::where('employee_id', $request->employee_id)
                                      ->where('status', 'active')
                                      ->where(function ($query) use ($request) {
                                          $query->whereNull('effective_to')
                                                ->orWhere('effective_to', '>=', $request->effective_from);
                                      })
                                      ->first();

        if ($existingSalary) {
            return response()->json([
                'success' => false,
                'message' => 'Employee already has an active salary for this period'
            ], 422);
        }

        $salary = EmployeeSalary::create($request->all());
        $salary->load('employee');

        return response()->json([
            'success' => true,
            'message' => 'Employee salary created successfully',
            'data' => $salary
        ], 201);
    }

    /**
     * Get specific employee salary
     */
    public function show(EmployeeSalary $salary)
    {
        $salary->load(['employee', 'payslips']);

        return response()->json([
            'success' => true,
            'data' => $salary
        ]);
    }

    /**
     * Update employee salary
     */
    public function update(Request $request, EmployeeSalary $salary)
    {
        $request->validate([
            'base_salary' => 'required|numeric|min:0',
            'pay_frequency' => 'required|in:monthly,weekly,bi-weekly',
            'currency' => 'required|string|size:3',
            'house_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
            'meal_allowance' => 'nullable|numeric|min:0',
            'medical_allowance' => 'nullable|numeric|min:0',
            'other_allowances' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'pension_contribution' => 'nullable|numeric|min:0',
            'insurance_deduction' => 'nullable|numeric|min:0',
            'other_deductions' => 'nullable|numeric|min:0',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
            'additional_benefits' => 'nullable|array',
        ]);

        $salary->update($request->all());
        $salary->load('employee');

        return response()->json([
            'success' => true,
            'message' => 'Employee salary updated successfully',
            'data' => $salary
        ]);
    }

    /**
     * Delete employee salary
     */
    public function destroy(EmployeeSalary $salary)
    {
        // Check if salary has associated payslips
        if ($salary->payslips()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete salary with existing payslips'
            ], 422);
        }

        $salary->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee salary deleted successfully'
        ]);
    }

    /**
     * Get salary by employee
     */
    public function byEmployee(Employee $employee)
    {
        $salaries = $employee->salaries()
                           ->orderBy('effective_from', 'desc')
                           ->get();

        return response()->json([
            'success' => true,
            'data' => $salaries
        ]);
    }

    /**
     * Get current salary for employee
     */
    public function currentSalary(Employee $employee)
    {
        $currentSalary = $employee->salaries()
                                ->active()
                                ->effectiveOn(Carbon::now())
                                ->first();

        if (!$currentSalary) {
            return response()->json([
                'success' => false,
                'message' => 'No active salary found for this employee'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $currentSalary
        ]);
    }

    /**
     * Bulk update salaries
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'salary_ids' => 'required|array',
            'salary_ids.*' => 'exists:employee_salaries,id',
            'increase_type' => 'required|in:percentage,fixed',
            'increase_value' => 'required|numeric|min:0',
            'effective_date' => 'required|date',
        ]);

        $updatedCount = 0;

        foreach ($request->salary_ids as $salaryId) {
            $salary = EmployeeSalary::find($salaryId);
            
            if ($salary) {
                $newBaseSalary = $salary->base_salary;
                
                if ($request->increase_type === 'percentage') {
                    $newBaseSalary = $salary->base_salary * (1 + $request->increase_value / 100);
                } else {
                    $newBaseSalary = $salary->base_salary + $request->increase_value;
                }

                // Create new salary record
                EmployeeSalary::create([
                    'employee_id' => $salary->employee_id,
                    'base_salary' => $newBaseSalary,
                    'pay_frequency' => $salary->pay_frequency,
                    'currency' => $salary->currency,
                    'house_allowance' => $salary->house_allowance,
                    'transport_allowance' => $salary->transport_allowance,
                    'meal_allowance' => $salary->meal_allowance,
                    'medical_allowance' => $salary->medical_allowance,
                    'other_allowances' => $salary->other_allowances,
                    'tax_rate' => $salary->tax_rate,
                    'pension_contribution' => $salary->pension_contribution,
                    'insurance_deduction' => $salary->insurance_deduction,
                    'other_deductions' => $salary->other_deductions,
                    'status' => 'active',
                    'effective_from' => $request->effective_date,
                    'notes' => "Bulk salary update - {$request->increase_type} increase of {$request->increase_value}",
                    'additional_benefits' => $salary->additional_benefits,
                ]);

                // End the old salary
                $salary->update([
                    'status' => 'inactive',
                    'effective_to' => Carbon::parse($request->effective_date)->subDay(),
                ]);

                $updatedCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Successfully updated {$updatedCount} employee salaries",
            'updated_count' => $updatedCount
        ]);
    }

    /**
     * Get salary statistics
     */
    public function statistics()
    {
        $stats = [
            'total_employees_with_salary' => EmployeeSalary::active()->distinct('employee_id')->count(),
            'average_salary' => EmployeeSalary::active()->avg('base_salary'),
            'highest_salary' => EmployeeSalary::active()->max('base_salary'),
            'lowest_salary' => EmployeeSalary::active()->min('base_salary'),
            'total_salary_budget' => EmployeeSalary::active()->sum('base_salary'),
            
            'salary_distribution' => EmployeeSalary::active()
                ->selectRaw('
                    CASE 
                        WHEN base_salary < 30000 THEN "Below 30K"
                        WHEN base_salary BETWEEN 30000 AND 50000 THEN "30K-50K"
                        WHEN base_salary BETWEEN 50001 AND 75000 THEN "50K-75K"
                        WHEN base_salary BETWEEN 75001 AND 100000 THEN "75K-100K"
                        ELSE "Above 100K"
                    END as range,
                    COUNT(*) as count
                ')
                ->groupBy('range')
                ->get(),
                
            'department_wise_average' => EmployeeSalary::active()
                ->join('employees', 'employee_salaries.employee_id', '=', 'employees.id')
                ->join('departments', 'employees.department_id', '=', 'departments.id')
                ->selectRaw('departments.name as department, AVG(base_salary) as average_salary')
                ->groupBy('departments.id', 'departments.name')
                ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
