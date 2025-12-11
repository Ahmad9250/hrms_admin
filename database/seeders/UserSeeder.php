<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        $admin = User::create([
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'email' => 'admin@hrms.com',
            'password' => Hash::make('admin123'),
            'phone' => '+1-555-0001',
            'status' => 'active',
            'is_admin' => true,
            'email_verified_at' => now(),
            'preferences' => [
                'theme' => 'light',
                'notifications' => [
                    'email' => true,
                    'push' => true,
                    'sms' => false
                ],
                'language' => 'en',
                'timezone' => 'America/New_York'
            ]
        ]);
        $admin->assignRole('admin');

        // Create HR Manager
        $hrManager = User::create([
            'first_name' => 'Sarah',
            'last_name' => 'Johnson',
            'email' => 'hr@hrms.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0002',
            'status' => 'active',
            'email_verified_at' => now(),
            'preferences' => [
                'theme' => 'light',
                'notifications' => [
                    'email' => true,
                    'push' => true,
                    'sms' => false
                ],
                'language' => 'en',
                'timezone' => 'America/New_York'
            ]
        ]);
        $hrManager->assignRole('hr_manager');

        // Create IT Manager
        $itManager = User::create([
            'first_name' => 'Michael',
            'last_name' => 'Chen',
            'email' => 'michael.chen@hrms.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0003',
            'status' => 'active',
            'email_verified_at' => now(),
            'preferences' => [
                'theme' => 'dark',
                'notifications' => [
                    'email' => true,
                    'push' => true,
                    'sms' => false
                ],
                'language' => 'en',
                'timezone' => 'America/New_York'
            ]
        ]);
        $itManager->assignRole('manager');

        // Create Finance Manager
        $financeManager = User::create([
            'first_name' => 'Emily',
            'last_name' => 'Davis',
            'email' => 'emily.davis@hrms.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0004',
            'status' => 'active',
            'email_verified_at' => now(),
            'preferences' => [
                'theme' => 'light',
                'notifications' => [
                    'email' => true,
                    'push' => false,
                    'sms' => false
                ],
                'language' => 'en',
                'timezone' => 'America/New_York'
            ]
        ]);
        $financeManager->assignRole('manager');

        // Create sample employees
        $employees = [
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@hrms.com',
                'phone' => '+1-555-1001',
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane.smith@hrms.com',
                'phone' => '+1-555-1002',
            ],
            [
                'first_name' => 'Robert',
                'last_name' => 'Wilson',
                'email' => 'robert.wilson@hrms.com',
                'phone' => '+1-555-1003',
            ],
            [
                'first_name' => 'Lisa',
                'last_name' => 'Anderson',
                'email' => 'lisa.anderson@hrms.com',
                'phone' => '+1-555-1004',
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Brown',
                'email' => 'david.brown@hrms.com',
                'phone' => '+1-555-1005',
            ],
            [
                'first_name' => 'Maria',
                'last_name' => 'Garcia',
                'email' => 'maria.garcia@hrms.com',
                'phone' => '+1-555-1006',
            ],
            [
                'first_name' => 'James',
                'last_name' => 'Miller',
                'email' => 'james.miller@hrms.com',
                'phone' => '+1-555-1007',
            ],
            [
                'first_name' => 'Jennifer',
                'last_name' => 'Taylor',
                'email' => 'jennifer.taylor@hrms.com',
                'phone' => '+1-555-1008',
            ],
            [
                'first_name' => 'William',
                'last_name' => 'Thomas',
                'email' => 'william.thomas@hrms.com',
                'phone' => '+1-555-1009',
            ],
            [
                'first_name' => 'Ashley',
                'last_name' => 'Jackson',
                'email' => 'ashley.jackson@hrms.com',
                'phone' => '+1-555-1010',
            ]
        ];

        foreach ($employees as $employeeData) {
            $user = User::create(array_merge($employeeData, [
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'preferences' => [
                    'theme' => fake()->randomElement(['light', 'dark']),
                    'notifications' => [
                        'email' => true,
                        'push' => fake()->boolean(),
                        'sms' => false
                    ],
                    'language' => 'en',
                    'timezone' => 'America/New_York'
                ]
            ]));
            
            $user->assignRole('employee');
        }

        $this->command->info('Users created successfully!');
        $this->command->info('Admin credentials: admin@hrms.com / password');
        $this->command->info('HR Manager credentials: hr@hrms.com / password');
        $this->command->info('All other users password: password');
    }
}