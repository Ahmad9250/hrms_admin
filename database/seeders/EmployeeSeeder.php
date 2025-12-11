<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::whereHas('roles', function($q) {
            $q->whereIn('name', ['hr', 'employee']);
        })->get();

        $departments = Department::all();
        $hrDept = $departments->where('code', 'HR')->first();
        $itDept = $departments->where('code', 'IT')->first();
        $finDept = $departments->where('code', 'FIN')->first();
        $mktDept = $departments->where('code', 'MKT')->first();

        // Create employee profiles for existing users
        $employeeData = [
            // HR Manager
            [
                'email' => 'hr@hrms.com',
                'department' => $hrDept,
                'designation_code' => 'HR-MGR',
                'basic_salary' => 85000,
                'employment_type' => 'full_time',
                'join_date' => '2020-01-15',
                'manager_email' => 'admin@hrms.com',
            ],
            // IT Manager  
            [
                'email' => 'michael.chen@hrms.com',
                'department' => $itDept,
                'designation_code' => 'IT-DIR',
                'basic_salary' => 165000,
                'employment_type' => 'full_time',
                'join_date' => '2019-03-01',
                'manager_email' => 'admin@hrms.com',
            ],
            // Finance Manager
            [
                'email' => 'emily.davis@hrms.com',
                'department' => $finDept,
                'designation_code' => 'FIN-DIR',
                'basic_salary' => 155000,
                'employment_type' => 'full_time',
                'join_date' => '2019-06-15',
                'manager_email' => 'admin@hrms.com',
            ],
            // Regular employees
            [
                'email' => 'john.doe@hrms.com',
                'department' => $itDept,
                'designation_code' => 'IT-SSE',
                'basic_salary' => 110000,
                'employment_type' => 'full_time',
                'join_date' => '2021-08-01',
                'manager_email' => 'michael.chen@hrms.com',
            ],
            [
                'email' => 'jane.smith@hrms.com',
                'department' => $hrDept,
                'designation_code' => 'HR-SPEC',
                'basic_salary' => 55000,
                'employment_type' => 'full_time',
                'join_date' => '2022-02-14',
                'manager_email' => 'hr@hrms.com',
            ],
            [
                'email' => 'robert.wilson@hrms.com',
                'department' => $finDept,
                'designation_code' => 'FIN-SA',
                'basic_salary' => 72000,
                'employment_type' => 'full_time',
                'join_date' => '2021-11-01',
                'manager_email' => 'emily.davis@hrms.com',
            ],
            [
                'email' => 'lisa.anderson@hrms.com',
                'department' => $mktDept,
                'designation_code' => 'MKT-MGR',
                'basic_salary' => 78000,
                'employment_type' => 'full_time',
                'join_date' => '2020-09-15',
                'manager_email' => 'admin@hrms.com',
            ],
            [
                'email' => 'david.brown@hrms.com',
                'department' => $itDept,
                'designation_code' => 'IT-SE',
                'basic_salary' => 75000,
                'employment_type' => 'full_time',
                'join_date' => '2022-05-01',
                'manager_email' => 'michael.chen@hrms.com',
            ],
            [
                'email' => 'maria.garcia@hrms.com',
                'department' => $mktDept,
                'designation_code' => 'MKT-DMS',
                'basic_salary' => 58000,
                'employment_type' => 'full_time',
                'join_date' => '2023-01-15',
                'manager_email' => 'lisa.anderson@hrms.com',
            ],
            [
                'email' => 'james.miller@hrms.com',
                'department' => $itDept,
                'designation_code' => 'IT-DEVOPS',
                'basic_salary' => 90000,
                'employment_type' => 'full_time',
                'join_date' => '2021-12-01',
                'manager_email' => 'michael.chen@hrms.com',
            ],
            [
                'email' => 'jennifer.taylor@hrms.com',
                'department' => $finDept,
                'designation_code' => 'FIN-ANALYST',
                'basic_salary' => 62000,
                'employment_type' => 'full_time',
                'join_date' => '2022-08-15',
                'manager_email' => 'emily.davis@hrms.com',
            ],
            [
                'email' => 'william.thomas@hrms.com',
                'department' => $itDept,
                'designation_code' => 'IT-SE',
                'basic_salary' => 68000,
                'employment_type' => 'contract',
                'join_date' => '2023-03-01',
                'manager_email' => 'michael.chen@hrms.com',
            ],
            [
                'email' => 'ashley.jackson@hrms.com',
                'department' => $hrDept,
                'designation_code' => 'HR-SPEC',
                'basic_salary' => 52000,
                'employment_type' => 'part_time',
                'join_date' => '2023-06-01',
                'manager_email' => 'hr@hrms.com',
            ],
        ];

        foreach ($employeeData as $data) {
            $user = User::where('email', $data['email'])->first();
            if (!$user) continue;

            $designation = Designation::where('code', $data['designation_code'])->first();
            if (!$designation) continue;

            $manager = isset($data['manager_email']) ? 
                User::where('email', $data['manager_email'])->first() : null;

            $joinDate = Carbon::parse($data['join_date']);
            $probationEnd = $data['employment_type'] === 'full_time' ? 
                $joinDate->copy()->addMonths(6) : null;

            Employee::create([
                'user_id' => $user->id,
                'employee_id' => Employee::generateEmployeeId(),
                'date_of_birth' => fake()->dateTimeBetween('-60 years', '-22 years')->format('Y-m-d'),
                'gender' => fake()->randomElement(['male', 'female']),
                'marital_status' => fake()->randomElement(['single', 'married', 'divorced']),
                'nationality' => 'American',
                'address' => fake()->streetAddress(),
                'city' => fake()->city(),
                'state' => fake()->state(),
                'postal_code' => fake()->postcode(),
                'country' => 'United States',
                'department_id' => $data['department']->id,
                'designation_id' => $designation->id,
                'manager_id' => $manager?->id,
                'join_date' => $joinDate,
                'probation_end_date' => $probationEnd,
                'employment_type' => $data['employment_type'],
                'status' => 'active',
                'basic_salary' => $data['basic_salary'],
                'house_allowance' => $data['basic_salary'] * 0.15, // 15% of basic
                'transport_allowance' => 500,
                'medical_allowance' => 300,
                'other_allowances' => 200,
                'salary_currency' => 'USD',
                'payment_frequency' => 'monthly',
                'bank_name' => fake()->randomElement(['Chase Bank', 'Bank of America', 'Wells Fargo', 'Citibank']),
                'bank_account_number' => fake()->bankAccountNumber(),
                'bank_routing_number' => fake()->numerify('#########'),
                'emergency_contact_name' => fake()->name(),
                'emergency_contact_relationship' => fake()->randomElement(['spouse', 'parent', 'sibling', 'friend']),
                'emergency_contact_phone' => fake()->phoneNumber(),
                'emergency_contact_email' => fake()->safeEmail(),
                'work_start_time' => '09:00:00',
                'work_end_time' => '17:00:00',
                'work_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'timezone' => 'America/New_York',
                'is_remote' => fake()->boolean(30), // 30% chance of remote
                'office_location' => $data['department']->location,
                'skills' => fake()->words(5),
                'notes' => fake()->sentence(),
            ]);
        }

        $this->command->info('Employee profiles created successfully!');
    }
}