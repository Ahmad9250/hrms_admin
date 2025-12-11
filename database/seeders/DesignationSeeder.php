<?php

namespace Database\Seeders;

use App\Models\Designation;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all();

        $designations = [
            // HR Department
            'HR' => [
                [
                    'title' => 'HR Director',
                    'code' => 'HR-DIR',
                    'description' => 'Leads HR strategy and oversees all HR functions',
                    'min_salary' => 120000,
                    'max_salary' => 180000,
                    'level' => 'director',
                    'responsibilities' => [
                        'Develop HR strategies aligned with business objectives',
                        'Oversee recruitment and talent management',
                        'Ensure compliance with employment laws',
                        'Lead organizational development initiatives'
                    ],
                    'requirements' => [
                        'Masters degree in HR or related field',
                        '10+ years of HR leadership experience',
                        'Strong knowledge of employment law',
                        'Excellent communication and leadership skills'
                    ]
                ],
                [
                    'title' => 'HR Manager',
                    'code' => 'HR-MGR',
                    'description' => 'Manages day-to-day HR operations and employee relations',
                    'min_salary' => 70000,
                    'max_salary' => 100000,
                    'level' => 'manager',
                    'responsibilities' => [
                        'Manage recruitment and onboarding processes',
                        'Handle employee relations and conflict resolution',
                        'Administer benefits and compensation programs',
                        'Conduct performance management activities'
                    ],
                    'requirements' => [
                        'Bachelors degree in HR or related field',
                        '5+ years of HR experience',
                        'PHR or SHRM certification preferred',
                        'Strong interpersonal skills'
                    ]
                ],
                [
                    'title' => 'HR Specialist',
                    'code' => 'HR-SPEC',
                    'description' => 'Supports HR functions in specific areas like recruitment or benefits',
                    'min_salary' => 45000,
                    'max_salary' => 65000,
                    'level' => 'mid',
                    'responsibilities' => [
                        'Support recruitment and selection processes',
                        'Maintain employee records and databases',
                        'Assist with benefits administration',
                        'Provide HR support to employees'
                    ],
                    'requirements' => [
                        'Bachelors degree in HR or related field',
                        '2-4 years of HR experience',
                        'Knowledge of HRIS systems',
                        'Attention to detail'
                    ]
                ]
            ],

            // IT Department
            'IT' => [
                [
                    'title' => 'IT Director',
                    'code' => 'IT-DIR',
                    'description' => 'Leads IT strategy and technology initiatives',
                    'min_salary' => 140000,
                    'max_salary' => 200000,
                    'level' => 'director',
                    'responsibilities' => [
                        'Develop IT strategy and roadmap',
                        'Oversee technology infrastructure',
                        'Lead digital transformation initiatives',
                        'Manage IT budget and vendor relationships'
                    ],
                    'requirements' => [
                        'Masters degree in Computer Science or related field',
                        '12+ years of IT leadership experience',
                        'Strong business acumen',
                        'Experience with enterprise technologies'
                    ]
                ],
                [
                    'title' => 'Senior Software Engineer',
                    'code' => 'IT-SSE',
                    'description' => 'Develops and maintains complex software applications',
                    'min_salary' => 90000,
                    'max_salary' => 130000,
                    'level' => 'senior',
                    'responsibilities' => [
                        'Design and develop software solutions',
                        'Mentor junior developers',
                        'Conduct code reviews',
                        'Architect technical solutions'
                    ],
                    'requirements' => [
                        'Bachelors degree in Computer Science',
                        '5+ years of software development experience',
                        'Proficiency in multiple programming languages',
                        'Experience with software architecture'
                    ]
                ],
                [
                    'title' => 'Software Engineer',
                    'code' => 'IT-SE',
                    'description' => 'Develops software applications and features',
                    'min_salary' => 60000,
                    'max_salary' => 90000,
                    'level' => 'mid',
                    'responsibilities' => [
                        'Write clean, maintainable code',
                        'Implement new features and bug fixes',
                        'Participate in code reviews',
                        'Collaborate with cross-functional teams'
                    ],
                    'requirements' => [
                        'Bachelors degree in Computer Science',
                        '2-5 years of software development experience',
                        'Proficiency in relevant programming languages',
                        'Understanding of software development lifecycle'
                    ]
                ],
                [
                    'title' => 'DevOps Engineer',
                    'code' => 'IT-DEVOPS',
                    'description' => 'Manages deployment pipelines and infrastructure',
                    'min_salary' => 70000,
                    'max_salary' => 110000,
                    'level' => 'mid',
                    'responsibilities' => [
                        'Manage CI/CD pipelines',
                        'Monitor system performance',
                        'Automate deployment processes',
                        'Ensure system security and compliance'
                    ],
                    'requirements' => [
                        'Bachelors degree in Computer Science or related field',
                        '3+ years of DevOps experience',
                        'Experience with cloud platforms',
                        'Knowledge of containerization technologies'
                    ]
                ]
            ],

            // Finance Department
            'FIN' => [
                [
                    'title' => 'Finance Director',
                    'code' => 'FIN-DIR',
                    'description' => 'Oversees financial planning and analysis',
                    'min_salary' => 130000,
                    'max_salary' => 190000,
                    'level' => 'director',
                    'responsibilities' => [
                        'Lead financial planning and analysis',
                        'Oversee accounting and reporting',
                        'Manage budgeting and forecasting',
                        'Ensure financial compliance'
                    ],
                    'requirements' => [
                        'CPA certification',
                        'Masters degree in Finance or Accounting',
                        '10+ years of finance leadership experience',
                        'Strong analytical skills'
                    ]
                ],
                [
                    'title' => 'Senior Accountant',
                    'code' => 'FIN-SA',
                    'description' => 'Manages complex accounting functions',
                    'min_salary' => 60000,
                    'max_salary' => 85000,
                    'level' => 'senior',
                    'responsibilities' => [
                        'Prepare financial statements',
                        'Manage month-end and year-end closing',
                        'Oversee accounts payable and receivable',
                        'Ensure compliance with accounting standards'
                    ],
                    'requirements' => [
                        'Bachelors degree in Accounting',
                        '5+ years of accounting experience',
                        'CPA certification preferred',
                        'Proficiency in accounting software'
                    ]
                ],
                [
                    'title' => 'Financial Analyst',
                    'code' => 'FIN-ANALYST',
                    'description' => 'Analyzes financial data and prepares reports',
                    'min_salary' => 50000,
                    'max_salary' => 70000,
                    'level' => 'mid',
                    'responsibilities' => [
                        'Prepare financial analysis and reports',
                        'Support budgeting and forecasting',
                        'Monitor financial performance',
                        'Assist with financial planning'
                    ],
                    'requirements' => [
                        'Bachelors degree in Finance or related field',
                        '2-4 years of financial analysis experience',
                        'Strong Excel and analytical skills',
                        'Knowledge of financial modeling'
                    ]
                ]
            ],

            // Marketing Department
            'MKT' => [
                [
                    'title' => 'Marketing Director',
                    'code' => 'MKT-DIR',
                    'description' => 'Leads marketing strategy and brand management',
                    'min_salary' => 110000,
                    'max_salary' => 160000,
                    'level' => 'director',
                    'responsibilities' => [
                        'Develop marketing strategy',
                        'Oversee brand management',
                        'Lead marketing campaigns',
                        'Manage marketing budget'
                    ],
                    'requirements' => [
                        'Masters degree in Marketing or MBA',
                        '8+ years of marketing leadership experience',
                        'Strong brand management experience',
                        'Digital marketing expertise'
                    ]
                ],
                [
                    'title' => 'Marketing Manager',
                    'code' => 'MKT-MGR',
                    'description' => 'Manages marketing campaigns and initiatives',
                    'min_salary' => 65000,
                    'max_salary' => 90000,
                    'level' => 'manager',
                    'responsibilities' => [
                        'Plan and execute marketing campaigns',
                        'Manage social media presence',
                        'Coordinate with external agencies',
                        'Track campaign performance'
                    ],
                    'requirements' => [
                        'Bachelors degree in Marketing',
                        '4+ years of marketing experience',
                        'Digital marketing experience',
                        'Strong project management skills'
                    ]
                ],
                [
                    'title' => 'Digital Marketing Specialist',
                    'code' => 'MKT-DMS',
                    'description' => 'Manages digital marketing channels and campaigns',
                    'min_salary' => 45000,
                    'max_salary' => 65000,
                    'level' => 'mid',
                    'responsibilities' => [
                        'Manage SEO/SEM campaigns',
                        'Create and manage content',
                        'Analyze digital marketing metrics',
                        'Optimize conversion rates'
                    ],
                    'requirements' => [
                        'Bachelors degree in Marketing or related field',
                        '2-4 years of digital marketing experience',
                        'Google Ads and Analytics certification',
                        'Knowledge of marketing automation tools'
                    ]
                ]
            ]
        ];

        foreach ($designations as $deptCode => $deptDesignations) {
            $department = $departments->where('code', $deptCode)->first();
            
            if ($department) {
                foreach ($deptDesignations as $designation) {
                    Designation::firstOrCreate(
                        [
                            'title' => $designation['title'],
                            'department_id' => $department->id
                        ], // Search by title and department
                        array_merge($designation, [
                            'department_id' => $department->id,
                            'status' => 'active'
                        ]) // Create with all data if not found
                    );
                }
            }
        }

        $this->command->info('Designations created successfully!');
    }
}