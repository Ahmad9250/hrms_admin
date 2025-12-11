<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            DepartmentSeeder::class,
            DesignationSeeder::class,
            // UserSeeder::class,
            // EmployeeSeeder::class,
            LeaveTypeSeeder::class,
        ]);
    }
}