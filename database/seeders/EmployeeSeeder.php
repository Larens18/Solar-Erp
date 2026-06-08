<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Departments (idempotent)
        $departmentNames = [
            'Sales',
            'Human Resources',
            'Accounts',
            'Procurement',
            'Warehouse',
            'Operations',
            'Retail',
        ];
        $departments = collect($departmentNames)->mapWithKeys(function ($name) {
            $d = Department::firstOrCreate(
                ['name' => $name],
                ['status' => 'Active', 'remarks' => null, 'created_by' => 1]
            );
            return [$name => $d->id];
        });

        // ── Employee roster
        $roster = [
            [
                'first_name'  => 'Priya',
                'last_name'   => 'Sharma',
                'mobile'      => '9810010001',
                'email'       => 'priya.sharma@guptaagro.test',
                'gender'      => 'Female',
                'dob'         => '1989-03-12',
                'designation' => 'Sales Manager',
                'department'  => 'Sales',
                'role'        => 'Sales Manager',
                'address'     => 'Lajpat Nagar, New Delhi',
            ],
            [
                'first_name'  => 'Rohit',
                'last_name'   => 'Kumar',
                'mobile'      => '9810010002',
                'email'       => 'rohit.kumar@guptaagro.test',
                'gender'      => 'Male',
                'dob'         => '1994-07-22',
                'designation' => 'Sr. Sales Executive',
                'department'  => 'Sales',
                'role'        => 'Sales Executive',
                'address'     => 'Sector 18, Noida',
            ],
            [
                'first_name'  => 'Anjali',
                'last_name'   => 'Verma',
                'mobile'      => '9810010003',
                'email'       => 'anjali.verma@guptaagro.test',
                'gender'      => 'Female',
                'dob'         => '1987-11-05',
                'designation' => 'HR Manager',
                'department'  => 'Human Resources',
                'role'        => 'HR Manager',
                'address'     => 'Indirapuram, Ghaziabad',
            ],
            [
                'first_name'  => 'Vikram',
                'last_name'   => 'Mehta',
                'mobile'      => '9810010004',
                'email'       => 'vikram.mehta@guptaagro.test',
                'gender'      => 'Male',
                'dob'         => '1985-01-30',
                'designation' => 'Accounts Manager',
                'department'  => 'Accounts',
                'role'        => 'Accounts Manager',
                'address'     => 'Saket, New Delhi',
            ],
            [
                'first_name'  => 'Suresh',
                'last_name'   => 'Patel',
                'mobile'      => '9810010005',
                'email'       => 'suresh.patel@guptaagro.test',
                'gender'      => 'Male',
                'dob'         => '1982-06-18',
                'designation' => 'Purchase Manager',
                'department'  => 'Procurement',
                'role'        => 'Purchase Manager',
                'address'     => 'Sector 21, Gurgaon',
            ],
            [
                'first_name'  => 'Neha',
                'last_name'   => 'Singh',
                'mobile'      => '9810010006',
                'email'       => 'neha.singh@guptaagro.test',
                'gender'      => 'Female',
                'dob'         => '1991-09-25',
                'designation' => 'Store Manager',
                'department'  => 'Warehouse',
                'role'        => 'Store Manager',
                'address'     => 'Vaishali, Ghaziabad',
            ],
            [
                'first_name'  => 'Rajesh',
                'last_name'   => 'Yadav',
                'mobile'      => '9810010007',
                'email'       => 'rajesh.yadav@guptaagro.test',
                'gender'      => 'Male',
                'dob'         => '1990-12-08',
                'designation' => 'Field Executive',
                'department'  => 'Operations',
                'role'        => 'Field Executive',
                'address'     => 'Mayur Vihar, New Delhi',
            ],
            [
                'first_name'  => 'Kiran',
                'last_name'   => 'Joshi',
                'mobile'      => '9810010008',
                'email'       => 'kiran.joshi@guptaagro.test',
                'gender'      => 'Female',
                'dob'         => '1993-04-14',
                'designation' => 'Retail Coordinator',
                'department'  => 'Retail',
                'role'        => 'Retail Coordinator',
                'address'     => 'Vasant Kunj, New Delhi',
            ],
        ];

        $defaultPassword = 'Welcome@2026';
        // Continue numbering from the highest existing EMP id (e.g. SuperAdmin is EMP0000).
        $lastEmployee = Employee::orderByDesc('id')->first();
        $nextNumber = 1;
        if ($lastEmployee && preg_match('/EMP(\d+)/', $lastEmployee->employee_id, $m)) {
            $nextNumber = (int) $m[1] + 1;
        }

        foreach ($roster as $row) {
            // Find or create the linked User (so the employee can log in).
            $user = User::where('email', $row['email'])
                ->orWhere('mobile', $row['mobile'])
                ->first();

            if (!$user) {
                $user = User::create([
                    'first_name' => $row['first_name'],
                    'last_name'  => $row['last_name'],
                    'mobile'     => $row['mobile'],
                    'email'      => $row['email'],
                    'address'    => $row['address'],
                    'user_type'  => 'web',
                    'password'   => Hash::make($defaultPassword),
                ]);
            }

            // Ensure exactly the configured Spatie role is set.
            if (Role::where('name', $row['role'])->exists()) {
                $user->syncRoles([$row['role']]);
            }

            // Idempotently link the Employee row to this user.
            $employee = Employee::where('user_id', $user->id)->first();
            if (!$employee) {
                $employee = Employee::create([
                    'employee_id'   => 'EMP' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT),
                    'first_name'    => $row['first_name'],
                    'last_name'     => $row['last_name'],
                    'mobile'        => $row['mobile'],
                    'email'         => $row['email'],
                    'gender'        => $row['gender'],
                    'dob'           => $row['dob'],
                    'address'       => $row['address'],
                    'department_id' => $departments[$row['department']] ?? null,
                    'designation'   => $row['designation'],
                    'user_id'       => $user->id,
                    'status'        => 'Active',
                    'task_enabled'  => true,
                    'created_by'    => 1,
                ]);
                $nextNumber++;
            } else {
                // Re-running the seeder refreshes department / designation
                // without minting a new employee_id.
                $employee->update([
                    'first_name'    => $row['first_name'],
                    'last_name'     => $row['last_name'],
                    'mobile'        => $row['mobile'],
                    'email'         => $row['email'],
                    'gender'        => $row['gender'],
                    'dob'           => $row['dob'],
                    'address'       => $row['address'],
                    'department_id' => $departments[$row['department']] ?? null,
                    'designation'   => $row['designation'],
                    'status'        => 'Active',
                    'task_enabled'  => true,
                ]);
            }
        }

        $this->command->info('Employees seeded successfully! (' . count($roster) . ' employees, default password: ' . $defaultPassword . ')');
    }
}
