<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'dashboard' => ['view', 'manage'],
            'users'     => ['view', 'create', 'edit', 'delete', 'manage'],
            'roles'     => ['view', 'create', 'edit', 'delete', 'manage'],
            'permissions' => ['view', 'create', 'edit', 'delete', 'manage'],
        ];

        $permissions = collect($modules)
            ->flatMap(function ($actions, $module) {
                return collect($actions)->map(fn ($action) => "{$action}_{$module}");
            })
            ->unique()
            ->values()
            ->all();

        collect($permissions)->each(function ($permission) {
            Permission::firstOrCreate(['name' => $permission]);
        });

        $roleNames = ['Developer', 'Admin', 'Employer'];
        $roles = Role::whereIn('name', $roleNames)->get()->keyBy('name');

        $getPerms = function ($modulesToGet, $actions = null) use ($modules) {
            $result = [];
            foreach ((array) $modulesToGet as $module) {
                $moduleActions = $modules[$module] ?? [];
                $actionsToUse = $actions ? (array) $actions : $moduleActions;
                foreach ($actionsToUse as $action) {
                    if (in_array($action, $moduleActions)) {
                        $result[] = "{$action}_{$module}";
                    }
                }
            }
            return $result;
        };

        if ($roles->has('Developer')) {
            $roles['Developer']->syncPermissions($permissions);
        }

        if ($roles->has('Admin')) {
            $adminPermissions = $getPerms(['dashboard', 'users', 'roles']);
            $roles['Admin']->syncPermissions($adminPermissions);
        }

        if ($roles->has('Employer')) {
            $roles['Employer']->syncPermissions($getPerms(['dashboard']));
        }
    }
}
