<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User Management
            'view users',
            'create users',
            'edit users',
            'delete users',
            
            // Employee Management
            'view employees',
            'create employees',
            'edit employees',
            'delete employees',
            'view own profile',
            'edit own profile',
            
            // Department Management
            'view departments',
            'create departments',
            'edit departments',
            'delete departments',
            
            // Designation Management
            'view designations',
            'create designations',
            'edit designations',
            'delete designations',
            
            // Attendance Management
            'view attendance',
            'manage attendance',
            'view own attendance',
            'punch in/out',
            
            // Leave Management
            'view leaves',
            'manage leaves',
            'apply leave',
            'view own leaves',
            'approve leaves',
            'manage leave types',
            
            // Payroll Management
            'view payroll',
            'manage payroll',
            'view own payslips',
            
            // Reports
            'view reports',
            'export reports',
            
            // Settings
            'manage settings',
            'view activity logs',
            
            // Dashboard
            'view dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Create roles (avoid duplicates)
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $hrRole = Role::firstOrCreate([
            'name' => 'hr_manager',
            'guard_name' => 'web',
        ]);

        $managerRole = Role::firstOrCreate([
            'name' => 'manager',
            'guard_name' => 'web',
        ]);

        $employeeRole = Role::firstOrCreate([
            'name' => 'employee',
            'guard_name' => 'web',
        ]);

        // Assign permissions to roles
        // Admin gets all permissions
        $adminRole->givePermissionTo(Permission::all());

        // HR gets most permissions except system settings  
        $hrPermissions = [
            'view users', 'create users', 'edit users',
            'view employees', 'create employees', 'edit employees', 'delete employees',
            'view departments', 'create departments', 'edit departments', 'delete departments',
            'view designations', 'create designations', 'edit designations', 'delete designations',
            'view attendance', 'manage attendance',
            'view leaves', 'manage leaves',
            'view payroll', 'manage payroll',
            'view reports', 'export reports',
            'view dashboard',
            'view own profile', 'edit own profile',
            'view own attendance', 'punch in/out',
            'apply leave', 'view own leaves',
            'view own payslips',
        ];
        $hrRole->givePermissionTo($hrPermissions);

        // Employee gets basic permissions
        $employeePermissions = [
            'view own profile', 'edit own profile',
            'view own attendance', 'punch in/out',
            'apply leave', 'view own leaves',
            'view own payslips',
            'view dashboard',
        ];
        $employeeRole->givePermissionTo($employeePermissions);

        $this->command->info('Roles and permissions created successfully!');
    }
}