<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeSalary;
use App\Models\PayrollBatch;
use App\Models\Payslip;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\LeaveType;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class ComprehensiveHRMSSeeder extends Seeder
{
    public function run(): void
    {
        // Create Permissions
        $permissions = [
            'view_dashboard', 'manage_employees', 'manage_departments', 'manage_payroll',
            'manage_attendance', 'manage_leaves', 'view_reports', 'manage_users',
            'manage_settings', 'approve_leaves', 'approve_payroll'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $hrRole = Role::firstOrCreate(['name' => 'HR Manager']);
        $employeeRole = Role::firstOrCreate(['name' => 'Employee']);
        $managerRole = Role::firstOrCreate(['name' => 'Department Manager']);

        // Assign permissions to roles
        $adminRole->givePermissionTo($permissions);
        $hrRole->givePermissionTo(['view_dashboard', 'manage_employees', 'manage_attendance', 'manage_leaves', 'approve_leaves', 'view_reports']);
        $managerRole->givePermissionTo(['view_dashboard', 'manage_employees', 'view_reports', 'approve_leaves']);
        $employeeRole->givePermissionTo(['view_dashboard']);

        // Create Users
        $admin = User::firstOrCreate([
            'email' => 'admin@hrms.com'
        ], [
            'name' => 'System Administrator',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('Admin');

        $hrManager = User::firstOrCreate([
            'email' => 'hr@hrms.com'
        ], [
            'name' => 'HR Manager',
            'password' => Hash::make('hr123'),
            'email_verified_at' => now(),
        ]);
        $hrManager->assignRole('HR Manager');

        // Create Designations (using correct department IDs)
        $designations = [
            ['title' => 'Chief Executive Officer', 'code' => 'CEO', 'department_id' => 1, 'level' => 1, 'description' => 'Top executive position'],
            ['title' => 'Chief Technology Officer', 'code' => 'CTO', 'department_id' => 3, 'level' => 2, 'description' => 'Technology leadership'],
            ['title' => 'HR Manager', 'code' => 'HRM', 'department_id' => 1, 'level' => 3, 'description' => 'Human resources management'],
            ['title' => 'Senior Developer', 'code' => 'SRD', 'department_id' => 3, 'level' => 4, 'description' => 'Senior software development'],
            ['title' => 'Junior Developer', 'code' => 'JRD', 'department_id' => 3, 'level' => 5, 'description' => 'Junior software development'],
            ['title' => 'Finance Manager', 'code' => 'FMG', 'department_id' => 4, 'level' => 3, 'description' => 'Financial management'],
            ['title' => 'Accountant', 'code' => 'ACC', 'department_id' => 4, 'level' => 4, 'description' => 'Accounting operations'],
            ['title' => 'Marketing Manager', 'code' => 'MMG', 'department_id' => 5, 'level' => 3, 'description' => 'Marketing strategy'],
            ['title' => 'Sales Executive', 'code' => 'SLE', 'department_id' => 6, 'level' => 4, 'description' => 'Sales operations'],
        ];

        foreach ($designations as $designation) {
            Designation::firstOrCreate($designation);
        }

        // Create Employees
        $employees = [
            [
                'employee_id' => 'EMP001',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@hrms.com',
                'phone' => '+1-555-0101',
                'date_of_birth' => '1985-03-15',
                'hire_date' => '2020-01-15',
                'department_id' => 3,
                'designation_id' => 2,
                'status' => 'active',
                'address' => '123 Tech Street, Silicon Valley',
                'emergency_contact' => 'Jane Doe: +1-555-0102',
            ],
            [
                'employee_id' => 'EMP002',
                'first_name' => 'Sarah',
                'last_name' => 'Johnson',
                'email' => 'sarah.johnson@hrms.com',
                'phone' => '+1-555-0103',
                'date_of_birth' => '1988-07-22',
                'hire_date' => '2021-03-10',
                'department_id' => 1,
                'designation_id' => 3,
                'status' => 'active',
                'address' => '456 HR Avenue, Business District',
                'emergency_contact' => 'Mark Johnson: +1-555-0104',
            ],
            [
                'employee_id' => 'EMP003',
                'first_name' => 'Mike',
                'last_name' => 'Wilson',
                'email' => 'mike.wilson@hrms.com',
                'phone' => '+1-555-0105',
                'date_of_birth' => '1990-11-08',
                'hire_date' => '2022-06-01',
                'department_id' => 3,
                'designation_id' => 4,
                'status' => 'active',
                'address' => '789 Code Lane, Developer City',
                'emergency_contact' => 'Lisa Wilson: +1-555-0106',
            ],
            [
                'employee_id' => 'EMP004',
                'first_name' => 'Emily',
                'last_name' => 'Davis',
                'email' => 'emily.davis@hrms.com',
                'phone' => '+1-555-0107',
                'date_of_birth' => '1992-05-12',
                'hire_date' => '2023-02-15',
                'department_id' => 4,
                'designation_id' => 6,
                'status' => 'active',
                'address' => '321 Finance Road, Money District',
                'emergency_contact' => 'David Davis: +1-555-0108',
            ],
            [
                'employee_id' => 'EMP005',
                'first_name' => 'Alex',
                'last_name' => 'Brown',
                'email' => 'alex.brown@hrms.com',
                'phone' => '+1-555-0109',
                'date_of_birth' => '1994-09-03',
                'hire_date' => '2023-05-20',
                'department_id' => 3,
                'designation_id' => 5,
                'status' => 'active',
                'address' => '654 Junior Street, Newbie Town',
                'emergency_contact' => 'Sam Brown: +1-555-0110',
            ],
        ];

        foreach ($employees as $empData) {
            $employee = Employee::firstOrCreate(['employee_id' => $empData['employee_id']], $empData);
            
            // Create user for employee
            $user = User::firstOrCreate([
                'email' => $empData['email']
            ], [
                'name' => $empData['first_name'] . ' ' . $empData['last_name'],
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]);
            
            $user->assignRole('Employee');
            
            // Link user to employee
            $employee->update(['user_id' => $user->id]);
        }

        // Create Employee Salaries
        $employees = Employee::all();
        foreach ($employees as $employee) {
            EmployeeSalary::firstOrCreate([
                'employee_id' => $employee->id,
                'effective_date' => $employee->hire_date,
            ], [
                'basic_salary' => rand(5000, 15000),
                'house_allowance' => rand(1000, 3000),
                'transport_allowance' => rand(500, 1500),
                'medical_allowance' => rand(800, 2000),
                'other_allowances' => rand(200, 1000),
            ]);
        }

        // Create Leave Types
        $leaveTypes = [
            ['name' => 'Annual Leave', 'days_allowed' => 25, 'carry_forward' => true, 'description' => 'Yearly vacation leave'],
            ['name' => 'Sick Leave', 'days_allowed' => 12, 'carry_forward' => false, 'description' => 'Medical leave'],
            ['name' => 'Maternity Leave', 'days_allowed' => 90, 'carry_forward' => false, 'description' => 'Maternity leave'],
            ['name' => 'Paternity Leave', 'days_allowed' => 15, 'carry_forward' => false, 'description' => 'Paternity leave'],
            ['name' => 'Emergency Leave', 'days_allowed' => 5, 'carry_forward' => false, 'description' => 'Emergency situations'],
        ];

        foreach ($leaveTypes as $leaveType) {
            LeaveType::firstOrCreate($leaveType);
        }

        // Create Attendance Records (last 30 days)
        foreach ($employees as $employee) {
            for ($i = 29; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                
                // Skip weekends
                if ($date->isWeekend()) {
                    continue;
                }
                
                $checkIn = $date->copy()->setTime(rand(8, 9), rand(0, 59));
                $checkOut = $checkIn->copy()->addHours(rand(8, 10))->addMinutes(rand(0, 59));
                
                Attendance::firstOrCreate([
                    'employee_id' => $employee->id,
                    'date' => $date->toDateString(),
                ], [
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'hours_worked' => $checkOut->diffInHours($checkIn),
                    'status' => rand(1, 20) > 1 ? 'present' : 'late', // 95% present, 5% late
                    'notes' => rand(1, 10) > 8 ? 'Worked from home' : null,
                ]);
            }
        }

        // Create Leave Applications
        $leaveTypes = LeaveType::all();
        foreach ($employees->take(3) as $employee) { // Only first 3 employees
            for ($i = 0; $i < rand(1, 3); $i++) {
                $startDate = Carbon::now()->subDays(rand(5, 60));
                $endDate = $startDate->copy()->addDays(rand(1, 5));
                
                Leave::firstOrCreate([
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveTypes->random()->id,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'reason' => 'Personal reasons',
                    'status' => ['pending', 'approved', 'rejected'][rand(0, 2)],
                    'applied_date' => $startDate->copy()->subDays(rand(1, 7)),
                ]);
            }
        }

        // Create Payroll Batch
        $payrollBatch = PayrollBatch::firstOrCreate([
            'name' => 'October 2025 Payroll',
            'period_start' => '2025-10-01',
            'period_end' => '2025-10-31',
            'status' => 'processed',
            'created_by' => $admin->id,
            'total_amount' => 0,
        ]);

        // Create Payslips
        $totalAmount = 0;
        foreach ($employees as $employee) {
            $salary = $employee->latestSalary;
            if ($salary) {
                $grossSalary = $salary->total_salary;
                $deductions = $grossSalary * 0.15; // 15% total deductions
                $netPay = $grossSalary - $deductions;
                $totalAmount += $netPay;
                
                Payslip::firstOrCreate([
                    'employee_id' => $employee->id,
                    'payroll_batch_id' => $payrollBatch->id,
                    'payslip_number' => 'PS-' . $employee->employee_id . '-202510',
                ], [
                    'employee_salary_id' => $salary->id,
                    'pay_period_start' => '2025-10-01',
                    'pay_period_end' => '2025-10-31',
                    'pay_date' => '2025-10-31',
                    'base_salary' => $salary->basic_salary,
                    'house_allowance' => $salary->house_allowance,
                    'transport_allowance' => $salary->transport_allowance,
                    'medical_allowance' => $salary->medical_allowance,
                    'other_allowances' => $salary->other_allowances,
                    'total_allowances' => $salary->house_allowance + $salary->transport_allowance + $salary->medical_allowance + $salary->other_allowances,
                    'gross_pay' => $grossSalary,
                    'total_earnings' => $grossSalary,
                    'income_tax' => $grossSalary * 0.10,
                    'pension_contribution' => $grossSalary * 0.05,
                    'total_deductions' => $deductions,
                    'net_pay' => $netPay,
                    'days_worked' => 22,
                    'status' => 'generated',
                ]);
            }
        }
        
        // Update payroll batch total
        $payrollBatch->update(['total_amount' => $totalAmount]);
    }
}
