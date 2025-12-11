<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leaveTypes = [
            [
                'name' => 'Annual Leave',
                'code' => 'AL',
                'description' => 'Annual vacation leave for all employees',
                'max_days_per_year' => 21,
                'max_consecutive_days' => 14,
                'min_days_notice' => 7,
                'is_paid' => true,
                'is_active' => true,
                'applicable_genders' => ['all'],
                'min_service_months' => 6,
                'carry_forward' => true,
                'carry_forward_max_days' => 5,
                'approval_required' => 'manager',
                'conditions' => 'Must have completed 6 months of service'
            ],
            [
                'name' => 'Sick Leave',
                'code' => 'SL',
                'description' => 'Leave for medical reasons and health issues',
                'max_days_per_year' => 10,
                'max_consecutive_days' => 7,
                'min_days_notice' => 0,
                'is_paid' => true,
                'is_active' => true,
                'applicable_genders' => ['all'],
                'min_service_months' => 0,
                'carry_forward' => false,
                'carry_forward_max_days' => null,
                'approval_required' => 'manager',
                'conditions' => 'Medical certificate required for more than 3 consecutive days'
            ],
            [
                'name' => 'Casual Leave',
                'code' => 'CL',
                'description' => 'Short-term leave for personal matters',
                'max_days_per_year' => 12,
                'max_consecutive_days' => 3,
                'min_days_notice' => 1,
                'is_paid' => true,
                'is_active' => true,
                'applicable_genders' => ['all'],
                'min_service_months' => 3,
                'carry_forward' => false,
                'carry_forward_max_days' => null,
                'approval_required' => 'manager',
                'conditions' => 'Cannot be clubbed with weekends or holidays'
            ],
            [
                'name' => 'Maternity Leave',
                'code' => 'ML',
                'description' => 'Leave for female employees during pregnancy and childbirth',
                'max_days_per_year' => 180,
                'max_consecutive_days' => 180,
                'min_days_notice' => 30,
                'is_paid' => true,
                'is_active' => true,
                'applicable_genders' => ['female'],
                'min_service_months' => 12,
                'carry_forward' => false,
                'carry_forward_max_days' => null,
                'approval_required' => 'hr',
                'conditions' => 'Medical certificate and proof of pregnancy required'
            ],
            [
                'name' => 'Paternity Leave',
                'code' => 'PL',
                'description' => 'Leave for male employees for childbirth support',
                'max_days_per_year' => 15,
                'max_consecutive_days' => 15,
                'min_days_notice' => 15,
                'is_paid' => true,
                'is_active' => true,
                'applicable_genders' => ['male'],
                'min_service_months' => 12,
                'carry_forward' => false,
                'carry_forward_max_days' => null,
                'approval_required' => 'hr',
                'conditions' => 'Birth certificate required'
            ],
            [
                'name' => 'Emergency Leave',
                'code' => 'EL',
                'description' => 'Leave for unexpected emergencies',
                'max_days_per_year' => 5,
                'max_consecutive_days' => 3,
                'min_days_notice' => 0,
                'is_paid' => true,
                'is_active' => true,
                'applicable_genders' => ['all'],
                'min_service_months' => 0,
                'carry_forward' => false,
                'carry_forward_max_days' => null,
                'approval_required' => 'manager',
                'conditions' => 'Valid reason and documentation required'
            ],
            [
                'name' => 'Bereavement Leave',
                'code' => 'BL',
                'description' => 'Leave for death in immediate family',
                'max_days_per_year' => 7,
                'max_consecutive_days' => 7,
                'min_days_notice' => 0,
                'is_paid' => true,
                'is_active' => true,
                'applicable_genders' => ['all'],
                'min_service_months' => 0,
                'carry_forward' => false,
                'carry_forward_max_days' => null,
                'approval_required' => 'manager',
                'conditions' => 'Death certificate or proof required'
            ],
            [
                'name' => 'Study Leave',
                'code' => 'STL',
                'description' => 'Leave for educational purposes and exams',
                'max_days_per_year' => 10,
                'max_consecutive_days' => 5,
                'min_days_notice' => 14,
                'is_paid' => false,
                'is_active' => true,
                'applicable_genders' => ['all'],
                'min_service_months' => 12,
                'carry_forward' => false,
                'carry_forward_max_days' => null,
                'approval_required' => 'hr',
                'conditions' => 'Must be job-related studies or professional development'
            ],
            [
                'name' => 'Unpaid Leave',
                'code' => 'UL',
                'description' => 'Extended leave without pay',
                'max_days_per_year' => 30,
                'max_consecutive_days' => 30,
                'min_days_notice' => 30,
                'is_paid' => false,
                'is_active' => true,
                'applicable_genders' => ['all'],
                'min_service_months' => 24,
                'carry_forward' => false,
                'carry_forward_max_days' => null,
                'approval_required' => 'admin',
                'conditions' => 'Special circumstances only, requires detailed justification'
            ],
            [
                'name' => 'Compensatory Off',
                'code' => 'CO',
                'description' => 'Time off in lieu of overtime work',
                'max_days_per_year' => 24,
                'max_consecutive_days' => 3,
                'min_days_notice' => 2,
                'is_paid' => true,
                'is_active' => true,
                'applicable_genders' => ['all'],
                'min_service_months' => 0,
                'carry_forward' => true,
                'carry_forward_max_days' => 12,
                'approval_required' => 'manager',
                'conditions' => 'Must be earned through overtime work'
            ],
        ];

        foreach ($leaveTypes as $leaveType) {
            LeaveType::firstOrCreate(
                ['name' => $leaveType['name']], // Search by name
                $leaveType // Create with all data if not found
            );
        }
    }
}