<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Human Resources',
                'code' => 'HR',
                'description' => 'Manages employee relations, recruitment, and organizational development',
                'status' => 'active',
                'budget' => 500000.00,
                'location' => 'Floor 2, Building A',
                'phone' => '+1-555-0101',
                'email' => 'hr@company.com',
            ],
            [
                'name' => 'Information Technology',
                'code' => 'IT',
                'description' => 'Develops and maintains technology infrastructure and software solutions',
                'status' => 'active',
                'budget' => 2000000.00,
                'location' => 'Floor 3, Building A',
                'phone' => '+1-555-0102',
                'email' => 'it@company.com',
            ],
            [
                'name' => 'Finance',
                'code' => 'FIN',
                'description' => 'Manages financial planning, accounting, and budget allocation',
                'status' => 'active',
                'budget' => 800000.00,
                'location' => 'Floor 1, Building A',
                'phone' => '+1-555-0103',
                'email' => 'finance@company.com',
            ],
            [
                'name' => 'Marketing',
                'code' => 'MKT',
                'description' => 'Handles brand promotion, customer acquisition, and market research',
                'status' => 'active',
                'budget' => 1200000.00,
                'location' => 'Floor 4, Building A',
                'phone' => '+1-555-0104',
                'email' => 'marketing@company.com',
            ],
            [
                'name' => 'Sales',
                'code' => 'SALES',
                'description' => 'Drives revenue generation through customer relationship management',
                'status' => 'active',
                'budget' => 1500000.00,
                'location' => 'Floor 5, Building A',
                'phone' => '+1-555-0105',
                'email' => 'sales@company.com',
            ],
            [
                'name' => 'Operations',
                'code' => 'OPS',
                'description' => 'Ensures smooth daily operations and process optimization',
                'status' => 'active',
                'budget' => 900000.00,
                'location' => 'Floor 1, Building B',
                'phone' => '+1-555-0106',
                'email' => 'operations@company.com',
            ],
            [
                'name' => 'Legal',
                'code' => 'LEGAL',
                'description' => 'Provides legal counsel and ensures regulatory compliance',
                'status' => 'active',
                'budget' => 400000.00,
                'location' => 'Floor 2, Building B',
                'phone' => '+1-555-0107',
                'email' => 'legal@company.com',
            ],
            [
                'name' => 'Research & Development',
                'code' => 'RND',
                'description' => 'Drives innovation and develops new products and technologies',
                'status' => 'active',
                'budget' => 1800000.00,
                'location' => 'Floor 3, Building B',
                'phone' => '+1-555-0108',
                'email' => 'rnd@company.com',
            ],
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate(
                ['code' => $department['code']], // Search by code
                $department // Create with all data if not found
            );
        }

        $this->command->info('Departments created successfully!');
    }
}