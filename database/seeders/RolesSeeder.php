<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $teams = config('permission.teams');
        $columnNames = config('permission.column_names');
        $teamForeignKey = $columnNames['team_foreign_key'] ?? 'team_id';

        $roleData = [
            ['name' => Str::slug('Super Administrator'), 'label' => 'Super Administrator', 'description' => 'Has full access to all system features', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Administrator'), 'label' => 'Administrator', 'description' => 'Has access to most system features', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Moderator'), 'label' => 'Moderator', 'description' => 'Has limited access to manage users', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('User'), 'label' => 'User', 'description' => 'Has basic access to the system', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Instructor'), 'label' => 'Instructor', 'description' => 'Has minimal access to the system', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Manager'), 'label' => 'Manager', 'description' => 'Has managerial access to the system', 'is_active' => true, 'guard_name' => 'web']
        ];

        if ($teams) {
            foreach ($roleData as &$role) {
                $role[$teamForeignKey] = 1; 
            }
        }

        foreach ($roleData as $role) {
            Role::firstOrCreate(
                [
                    'name'       => $role['name'],
                    'guard_name' => $role['guard_name'],
                ],
                $role
            );
        }

        $this->command->info('✅ Roles validated and created successfully!');
        $this->command->info('👥 Total Roles: ' . Role::count());
    }
}