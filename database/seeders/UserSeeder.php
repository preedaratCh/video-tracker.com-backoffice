<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Developer user
        $developer = User::firstOrCreate(
            ['email' => 'developer@email.com'],
            [
                'name' => 'Developer',
                'password' => 'password',
            ]
        );
        $developer->assignRole('Developer');

        // Create Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@email.com'],
            [
                'name' => 'Admin',
                'password' => 'password',
            ]
        );
        $admin->assignRole('Admin');

        // Create Employer user
        $employer = User::firstOrCreate(
            ['email' => 'employer@email.com'],
            [
                'name' => 'Employer',
                'password' => 'password',
            ]
        );
        $employer->assignRole('Employer');
    }
}
