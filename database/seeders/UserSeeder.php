<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $roles = ['Super Admin'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Global Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'first_name' => 'Super',
                'last_name'  => 'Admin',
                'mobile'     => '9876543210',
                'user_type'  => 'web',
                'address'    => 'India',
                'password'   => Hash::make('Success2026$'),
            ]
        );
        $admin->assignRole('Super Admin');

        // Mirror the Super Admin into the employees table so they can be @mentioned
        // and participate in employee task chatter alongside everyone else.
        Employee::updateOrCreate(
            ['user_id' => $admin->id],
            [
                'employee_id'  => 'EMP0000',
                'first_name'   => $admin->first_name,
                'last_name'    => $admin->last_name,
                'mobile'       => $admin->mobile,
                'email'        => $admin->email,
                'designation'  => 'Administrator',
                'status'       => 'Active',
                'task_enabled' => true,
                'created_by'   => $admin->id,
            ]
        );
    }
}
