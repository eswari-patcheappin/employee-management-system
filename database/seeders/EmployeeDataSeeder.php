<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $departments = [
                'Information Technology' => 'Software development, infrastructure and IT support.',
                'Human Resources' => 'Recruitment, employee engagement and HR operations.',
                'Finance' => 'Accounting, budgeting and financial management.',
                'Marketing' => 'Brand management and digital marketing.',
                'Operations' => 'Business operations and process management.',
                'Sales' => 'Business development and customer acquisition.',
                'Customer Support' => 'Customer assistance and service management.',
                'Administration' => 'Office administration and internal coordination.',
            ];

            $departmentIds = [];

            // Create default Admin login account
            User::firstOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Super Admin',
                    'password' => Hash::make(
                        config('app.admin_default_password')
                    ),
                    'role' => 'admin',
                ]
            );

            foreach ($departments as $name => $description) {
                $department = Department::firstOrCreate(
                    ['name' => $name],
                    ['description' => $description]
                );

                $departmentIds[$name] = $department->id;
            }

            // Name, Department, Designation, Salary, Status

            $employees = [

                // Information Technology
                ['Arun Kumar', 'Information Technology', 'Software Developer', 45000, 'Active'],
                ['Karthik Raj', 'Information Technology', 'Senior Developer', 75000, 'Active'],
                ['Divya Suresh', 'Information Technology', 'Frontend Developer', 42000, 'Active'],
                ['Vignesh Kumar', 'Information Technology', 'Backend Developer', 48000, 'Active'],
                ['Sneha Ravi', 'Information Technology', 'UI/UX Designer', 40000, 'Active'],
                ['Prakash Mani', 'Information Technology', 'DevOps Engineer', 65000, 'Active'],
                ['Nandhini Raj', 'Information Technology', 'QA Engineer', 38000, 'Active'],
                ['Sanjay Krishna', 'Information Technology', 'Full Stack Developer', 55000, 'Active'],
                ['Harini Devi', 'Information Technology', 'Business Analyst', 46000, 'Active'],
                ['Ashwin Kumar', 'Information Technology', 'System Administrator', 42000, 'Inactive'],

                // Human Resources
                ['Priya Sharma', 'Human Resources', 'HR Manager', 60000, 'Active'],
                ['Keerthana Ravi', 'Human Resources', 'HR Executive', 32000, 'Active'],
                ['Meena Kumari', 'Human Resources', 'Recruitment Specialist', 35000, 'Active'],
                ['Rahul Verma', 'Human Resources', 'HR Assistant', 25000, 'Inactive'],

                // Finance
                ['Ravi Shankar', 'Finance', 'Finance Manager', 70000, 'Active'],
                ['Lakshmi Narayanan', 'Finance', 'Senior Accountant', 48000, 'Active'],
                ['Deepak Kumar', 'Finance', 'Accountant', 35000, 'Active'],
                ['Anitha Devi', 'Finance', 'Financial Analyst', 45000, 'Active'],
                ['Sathish Babu', 'Finance', 'Accounts Assistant', 28000, 'Inactive'],

                // Marketing
                ['Swetha Raj', 'Marketing', 'Marketing Manager', 58000, 'Active'],
                ['Ajay Kumar', 'Marketing', 'Digital Marketing Executive', 35000, 'Active'],
                ['Pooja Ramesh', 'Marketing', 'Content Writer', 30000, 'Active'],
                ['Surya Prakash', 'Marketing', 'SEO Specialist', 38000, 'Active'],
                ['Monisha Devi', 'Marketing', 'Social Media Executive', 29000, 'Inactive'],

                // Operations
                ['Manoj Kumar', 'Operations', 'Operations Manager', 65000, 'Active'],
                ['Balaji Raj', 'Operations', 'Operations Executive', 35000, 'Active'],
                ['Janani Ravi', 'Operations', 'Process Analyst', 42000, 'Active'],
                ['Gokul Krishna', 'Operations', 'Project Coordinator', 40000, 'Active'],
                ['Reshma Devi', 'Operations', 'Quality Analyst', 36000, 'Active'],
                ['Dinesh Kumar', 'Operations', 'Operations Assistant', 27000, 'Inactive'],

                // Sales
                ['Vijay Anand', 'Sales', 'Sales Manager', 62000, 'Active'],
                ['Akash Raj', 'Sales', 'Sales Executive', 35000, 'Active'],
                ['Aishwarya Ravi', 'Sales', 'Business Development Executive', 42000, 'Active'],
                ['Siva Kumar', 'Sales', 'Account Executive', 38000, 'Active'],

                // Customer Support
                ['Ramya Devi', 'Customer Support', 'Support Manager', 50000, 'Active'],
                ['Mohan Raj', 'Customer Support', 'Support Executive', 28000, 'Active'],
                ['Kavitha Suresh', 'Customer Support', 'Customer Success Executive', 35000, 'Active'],
                ['Naveen Kumar', 'Customer Support', 'Technical Support Engineer', 32000, 'Inactive'],

                // Administration
                ['Senthil Kumar', 'Administration', 'Admin Manager', 48000, 'Active'],
                ['Bhavani Raj', 'Administration', 'Office Administrator', 30000, 'Active'],
            ];

            foreach ($employees as $index => $record) {

                [
                    $name,
                    $department,
                    $designation,
                    $salary,
                    $status
                ] = $record;

                $number = $index + 1;

                $email = strtolower(
                    str_replace(' ', '.', $name)
                ).'.'.$number.'@example.com';

                $user = User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => Hash::make(
                            config('app.employee_default_password')
                        ),
                        'role' => 'employee',
                    ]
                );

                // Create employee record and link login account.

                $employee = Employee::firstOrCreate(
                    ['email' => $email],
                    [
                        'user_id' => $user->id,
                        'department_id' => $departmentIds[$department],
                        'name' => $name,
                        'phone' => '00000'.str_pad(
                            $number,
                            5,
                            '0',
                            STR_PAD_LEFT
                        ),
                        'designation' => $designation,
                        'salary' => $salary,
                        'joining_date' => now()
                            ->subDays(90 + ($index * 17))
                            ->format('Y-m-d'),
                        'status' => $status,
                        'profile_image' => null,
                    ]
                );

                // Link existing employee records if user_id is missing.
                if (! $employee->user_id) {
                    $employee->user_id = $user->id;
                    $employee->save();
                }
            }
        });

        $this->command->info(
            'Sample departments, employees and login accounts seeded successfully!'
        );

        $this->command->info(
            'Total Departments: '.Department::count()
        );

        $this->command->info(
            'Total Employees: '.Employee::count()
        );

        $this->command->info(
            'Total Employee Login Accounts: '.
            User::where('role', 'employee')->count()
        );
    }
}
