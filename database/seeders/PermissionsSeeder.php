<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Get configuration values
        $teams = config('permission.teams');
        $columnNames = config('permission.column_names');
        $teamForeignKey = $columnNames['team_foreign_key'] ?? 'team_id';

        // Create permissions
        $permissions = [
            // User permissions
            [
                'name' => 'view users',
                'module' => 'users',
                'label' => 'View Users',
                'description' => 'Allows viewing user records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create users',
                'module' => 'users',
                'label' => 'Create Users',
                'description' => 'Allows creating new user records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit users',
                'module' => 'users',
                'label' => 'Edit Users',
                'description' => 'Allows editing user records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete users',
                'module' => 'users',
                'label' => 'Delete Users',
                'description' => 'Allows deleting user records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            // Role permissions
            [
                'name' => 'view roles',
                'module' => 'roles',
                'label' => 'View Roles',
                'description' => 'Allows viewing role records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create roles',
                'module' => 'roles',
                'label' => 'Create Roles',
                'description' => 'Allows creating new role records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit roles',
                'module' => 'roles',
                'label' => 'Edit Roles',
                'description' => 'Allows editing role records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete roles',
                'module' => 'roles',
                'label' => 'Delete Roles',
                'description' => 'Allows deleting role records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            // Permission permissions
            [
                'name' => 'view permissions',
                'module' => 'permissions',
                'label' => 'View Permissions',
                'description' => 'Allows viewing permission records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create permissions',
                'module' => 'permissions',
                'label' => 'Create Permissions',
                'description' => 'Allows creating new permission records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit permissions',
                'module' => 'permissions',
                'label' => 'Edit Permissions',
                'description' => 'Allows editing permission records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete permissions',
                'module' => 'permissions',
                'label' => 'Delete Permissions',
                'description' => 'Allows deleting permission records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            // Dashboard permissions
            [
                'name' => 'view dashboard',
                'module' => 'dashboard',
                'label' => 'View Dashboard',
                'description' => 'Allows viewing the dashboard',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'view analytics',
                'module' => 'dashboard',
                'label' => 'View Analytics',
                'description' => 'Allows viewing analytics data',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            // System permissions
            [
                'name' => 'manage settings',
                'module' => 'system',
                'label' => 'Manage Settings',
                'description' => 'Allows managing system settings',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'view logs',
                'module' => 'system',
                'label' => 'View Logs',
                'description' => 'Allows viewing system logs',
                'is_active' => true,
                'guard_name' => 'web',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Create roles and assign permissions
        $roleData = [
            [
                'name' => 'super-admin',
                'label' => 'Super Administrator',
                'description' => 'Has full access to all system features',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'admin',
                'label' => 'Administrator',
                'description' => 'Has access to most system features',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'moderator',
                'label' => 'Moderator',
                'description' => 'Has limited access to manage users',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'user',
                'label' => 'User',
                'description' => 'Has basic access to the system',
                'is_active' => true,
                'guard_name' => 'web',
            ],
        ];

        // If teams are enabled, add team_foreign_key
        if ($teams) {
            foreach ($roleData as &$role) {
                $role[$teamForeignKey] = 1; // Default to team ID 1; adjust as needed
            }
        }

        // Create roles
        $superAdminRole = Role::create($roleData[0]);
        $adminRole = Role::create($roleData[1]);
        $moderatorRole = Role::create($roleData[2]);
        $userRole = Role::create($roleData[3]);

        // Assign permissions to roles
        $superAdminRole->givePermissionTo(Permission::all());
        $adminRole->givePermissionTo([
            'view dashboard',
            'view analytics',
            'view users',
            'create users',
            'edit users',
            'view roles',
            'create roles',
            'edit roles',
            'view permissions',
        ]);
        $moderatorRole->givePermissionTo([
            'view dashboard',
            'view users',
            'edit users',
        ]);
        $userRole->givePermissionTo([
            'view dashboard',
        ]);

        // Create a super admin user
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_active' => true,
            'language' => 'en',
        ]);

        // Assign the super-admin role to the user
        $superAdmin->assignRole('super-admin');

        $this->command->info('Permissions and roles created successfully!');
        $this->command->info('Super Admin created with email: admin@example.com and password: password');
    }
}