<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class EmployeeRoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'Super Admin',
            'Admin',
            'Accounts Manager',
            'Sales Manager',
            'Sales Executive',
            'Purchase Manager',
            'Store Manager',
            'Warehouse Incharge',
            'Dispatch Executive',
            'Retail Coordinator',
            'Field Executive',
            'HR Manager',
            'Operator',
        ];

        foreach ($roles as $name) {
            Role::firstOrCreate(['name' => $name]);
        }
    }
}
