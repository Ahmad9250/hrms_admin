<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index(Request $request)
    {
        $this->authorize('view employees');

        $query = Employee::with(['user', 'department', 'designation', 'manager'])
            ->active();

        // Apply filters
        if ($request->has('department_id') && $request->department_id) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->has('designation_id') && $request->designation_id) {
            $query->where('designation_id', $request->designation_id);
        }

        if ($request->has('employment_type') && $request->employment_type) {
            $query->where('employment_type', $request->employment_type);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('employee_id', 'like', "%{$search}%");
        }

        $employees = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'employees' => $employees->through(function ($employee) {
                return [
                    'id' => $employee->id,
                    'employee_id' => $employee->employee_id,
                    'user' => [
                        'id' => $employee->user->id,
                        'full_name' => $employee->user->full_name,
                        'email' => $employee->user->email,
                        'phone' => $employee->user->phone,
                        'avatar_url' => $employee->user->avatar_url,
                    ],
                    'department' => $employee->department,
                    'designation' => $employee->designation,
                    'manager' => $employee->manager ? [
                        'id' => $employee->manager->id,
                        'name' => $employee->manager->full_name,
                        'email' => $employee->manager->email,
                    ] : null,
                    'join_date' => $employee->join_date,
                    'employment_type' => $employee->employment_type,
                    'status' => $employee->status,
                    'basic_salary' => $employee->basic_salary,
                    'total_salary' => $employee->total_salary,
                    'years_of_service' => $employee->years_of_service,
                    'is_on_probation' => $employee->isOnProbation(),
                ];
            }),
            'meta' => [
                'current_page' => $employees->currentPage(),
                'last_page' => $employees->lastPage(),
                'per_page' => $employees->perPage(),
                'total' => $employees->total(),
            ],
        ]);
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request)
    {
        $this->authorize('create employees');

        $request->validate([
            // User information
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
            
            // Employee information
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
            'manager_id' => 'nullable|exists:users,id',
            'join_date' => 'required|date',
            'employment_type' => 'required|in:full_time,part_time,contract,intern,consultant',
            'basic_salary' => 'required|numeric|min:0',
            'house_allowance' => 'nullable|numeric|min:0',
            'transport_allowance' => 'nullable|numeric|min:0',
            'medical_allowance' => 'nullable|numeric|min:0',
            'other_allowances' => 'nullable|numeric|min:0',
            
            // Personal information
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'nationality' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            
            // Emergency contact
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_email' => 'nullable|email',
            
            // Work schedule
            'work_start_time' => 'nullable|date_format:H:i',
            'work_end_time' => 'nullable|date_format:H:i',
            'work_days' => 'nullable|array',
            'is_remote' => 'boolean',
            'office_location' => 'nullable|string|max:255',
        ]);

        // Create user first
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Assign employee role
        $user->assignRole('employee');

        // Create employee profile
        $employee = Employee::create([
            'user_id' => $user->id,
            'employee_id' => Employee::generateEmployeeId(),
            'department_id' => $request->department_id,
            'designation_id' => $request->designation_id,
            'manager_id' => $request->manager_id,
            'join_date' => $request->join_date,
            'probation_end_date' => $request->employment_type === 'full_time' ? 
                \Carbon\Carbon::parse($request->join_date)->addMonths(6) : null,
            'employment_type' => $request->employment_type,
            'basic_salary' => $request->basic_salary,
            'house_allowance' => $request->house_allowance ?? 0,
            'transport_allowance' => $request->transport_allowance ?? 0,
            'medical_allowance' => $request->medical_allowance ?? 0,
            'other_allowances' => $request->other_allowances ?? 0,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'marital_status' => $request->marital_status,
            'nationality' => $request->nationality,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'postal_code' => $request->postal_code,
            'country' => $request->country,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_contact_relationship' => $request->emergency_contact_relationship,
            'emergency_contact_phone' => $request->emergency_contact_phone,
            'emergency_contact_email' => $request->emergency_contact_email,
            'work_start_time' => $request->work_start_time ?? '09:00:00',
            'work_end_time' => $request->work_end_time ?? '17:00:00',
            'work_days' => $request->work_days ?? ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
            'is_remote' => $request->is_remote ?? false,
            'office_location' => $request->office_location,
        ]);

        $employee->load(['user', 'department', 'designation', 'manager']);

        return response()->json([
            'message' => 'Employee created successfully',
            'employee' => [
                'id' => $employee->id,
                'employee_id' => $employee->employee_id,
                'user' => [
                    'id' => $employee->user->id,
                    'full_name' => $employee->user->full_name,
                    'email' => $employee->user->email,
                    'phone' => $employee->user->phone,
                ],
                'department' => $employee->department,
                'designation' => $employee->designation,
                'manager' => $employee->manager ? [
                    'id' => $employee->manager->id,
                    'name' => $employee->manager->full_name,
                ] : null,
                'join_date' => $employee->join_date,
                'employment_type' => $employee->employment_type,
                'status' => $employee->status,
            ],
        ], 201);
    }

    /**
     * Display the specified employee.
     */
    public function show(Employee $employee)
    {
        $this->authorize('view employees');

        $employee->load(['user', 'department', 'designation', 'manager', 'subordinates.user']);

        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'employee_id' => $employee->employee_id,
                'user' => [
                    'id' => $employee->user->id,
                    'first_name' => $employee->user->first_name,
                    'last_name' => $employee->user->last_name,
                    'full_name' => $employee->user->full_name,
                    'email' => $employee->user->email,
                    'phone' => $employee->user->phone,
                    'avatar_url' => $employee->user->avatar_url,
                    'status' => $employee->user->status,
                ],
                'personal_info' => [
                    'date_of_birth' => $employee->date_of_birth,
                    'age' => $employee->age,
                    'gender' => $employee->gender,
                    'marital_status' => $employee->marital_status,
                    'nationality' => $employee->nationality,
                    'address' => $employee->address,
                    'city' => $employee->city,
                    'state' => $employee->state,
                    'postal_code' => $employee->postal_code,
                    'country' => $employee->country,
                ],
                'employment_info' => [
                    'department' => $employee->department,
                    'designation' => $employee->designation,
                    'manager' => $employee->manager ? [
                        'id' => $employee->manager->id,
                        'name' => $employee->manager->full_name,
                        'email' => $employee->manager->email,
                    ] : null,
                    'join_date' => $employee->join_date,
                    'probation_end_date' => $employee->probation_end_date,
                    'employment_type' => $employee->employment_type,
                    'status' => $employee->status,
                    'years_of_service' => $employee->years_of_service,
                    'is_on_probation' => $employee->isOnProbation(),
                ],
                'salary_info' => [
                    'basic_salary' => $employee->basic_salary,
                    'house_allowance' => $employee->house_allowance,
                    'transport_allowance' => $employee->transport_allowance,
                    'medical_allowance' => $employee->medical_allowance,
                    'other_allowances' => $employee->other_allowances,
                    'total_salary' => $employee->total_salary,
                    'currency' => $employee->salary_currency,
                    'payment_frequency' => $employee->payment_frequency,
                ],
                'emergency_contact' => [
                    'name' => $employee->emergency_contact_name,
                    'relationship' => $employee->emergency_contact_relationship,
                    'phone' => $employee->emergency_contact_phone,
                    'email' => $employee->emergency_contact_email,
                ],
                'work_schedule' => [
                    'start_time' => $employee->work_start_time,
                    'end_time' => $employee->work_end_time,
                    'work_days' => $employee->work_days,
                    'timezone' => $employee->timezone,
                    'is_remote' => $employee->is_remote,
                    'office_location' => $employee->office_location,
                ],
                'subordinates' => $employee->subordinates->map(function ($subordinate) {
                    return [
                        'id' => $subordinate->id,
                        'employee_id' => $subordinate->employee_id,
                        'name' => $subordinate->user->full_name,
                        'designation' => $subordinate->designation->title,
                        'email' => $subordinate->user->email,
                    ];
                }),
                'documents' => $employee->documents,
                'skills' => $employee->skills,
                'notes' => $employee->notes,
            ],
        ]);
    }

    /**
     * Get employee statistics.
     */
    public function statistics()
    {
        $this->authorize('view employees');

        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        $onProbation = Employee::whereNotNull('probation_end_date')
            ->where('probation_end_date', '>', now())
            ->count();
        
        $employeesByDepartment = Department::withCount('activeEmployees')
            ->get()
            ->map(function ($dept) {
                return [
                    'name' => $dept->name,
                    'count' => $dept->active_employees_count,
                ];
            });

        $employeesByType = Employee::selectRaw('employment_type, COUNT(*) as count')
            ->where('status', 'active')
            ->groupBy('employment_type')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->employment_type => $item->count];
            });

        return response()->json([
            'statistics' => [
                'total_employees' => $totalEmployees,
                'active_employees' => $activeEmployees,
                'on_probation' => $onProbation,
                'by_department' => $employeesByDepartment,
                'by_employment_type' => $employeesByType,
            ],
        ]);
    }
}