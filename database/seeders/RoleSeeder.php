<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define roles
        $roles = [
            'Developer',
            'Admin',
            'Employer',
        ];

        // Create roles if they do not exist
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Optionally, assign permissions to roles here if needed
        // Example:
        // $developerRole = Role::where('name', 'Developer')->first();
        // $developerRole->givePermissionTo(Permission::all());
    }
}
