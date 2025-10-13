<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

// class PermissionsSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         // Reset cached roles and permissions
//         app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

//         // Get configuration values
//         $teams = config('permission.teams');
//         $columnNames = config('permission.column_names');
//         $teamForeignKey = $columnNames['team_foreign_key'] ?? 'team_id';

//         // Create permissions
//         $permissions = [
//             // User permissions
//             [
//                 'name' => 'view users',
//                 'module' => 'users',
//                 'label' => 'View Users',
//                 'description' => 'Allows viewing user records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'create users',
//                 'module' => 'users',
//                 'label' => 'Create Users',
//                 'description' => 'Allows creating new user records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'edit users',
//                 'module' => 'users',
//                 'label' => 'Edit Users',
//                 'description' => 'Allows editing user records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'delete users',
//                 'module' => 'users',
//                 'label' => 'Delete Users',
//                 'description' => 'Allows deleting user records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             // Role permissions
//             [
//                 'name' => 'view roles',
//                 'module' => 'roles',
//                 'label' => 'View Roles',
//                 'description' => 'Allows viewing role records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'create roles',
//                 'module' => 'roles',
//                 'label' => 'Create Roles',
//                 'description' => 'Allows creating new role records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'edit roles',
//                 'module' => 'roles',
//                 'label' => 'Edit Roles',
//                 'description' => 'Allows editing role records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'delete roles',
//                 'module' => 'roles',
//                 'label' => 'Delete Roles',
//                 'description' => 'Allows deleting role records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             // Permission permissions
//             [
//                 'name' => 'view permissions',
//                 'module' => 'permissions',
//                 'label' => 'View Permissions',
//                 'description' => 'Allows viewing permission records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'create permissions',
//                 'module' => 'permissions',
//                 'label' => 'Create Permissions',
//                 'description' => 'Allows creating new permission records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'edit permissions',
//                 'module' => 'permissions',
//                 'label' => 'Edit Permissions',
//                 'description' => 'Allows editing permission records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'delete permissions',
//                 'module' => 'permissions',
//                 'label' => 'Delete Permissions',
//                 'description' => 'Allows deleting permission records',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             // Dashboard permissions
//             [
//                 'name' => 'view dashboard',
//                 'module' => 'dashboard',
//                 'label' => 'View Dashboard',
//                 'description' => 'Allows viewing the dashboard',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'view analytics',
//                 'module' => 'dashboard',
//                 'label' => 'View Analytics',
//                 'description' => 'Allows viewing analytics data',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             // System permissions
//             [
//                 'name' => 'manage settings',
//                 'module' => 'system',
//                 'label' => 'Manage Settings',
//                 'description' => 'Allows managing system settings',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'view logs',
//                 'module' => 'system',
//                 'label' => 'View Logs',
//                 'description' => 'Allows viewing system logs',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//         ];

//         foreach ($permissions as $permission) {
//             Permission::create($permission);
//         }

//         // Create roles and assign permissions
//         $roleData = [
//             [
//                 'name' => 'super-admin',
//                 'label' => 'Super Administrator',
//                 'description' => 'Has full access to all system features',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'admin',
//                 'label' => 'Administrator',
//                 'description' => 'Has access to most system features',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'moderator',
//                 'label' => 'Moderator',
//                 'description' => 'Has limited access to manage users',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//             [
//                 'name' => 'user',
//                 'label' => 'User',
//                 'description' => 'Has basic access to the system',
//                 'is_active' => true,
//                 'guard_name' => 'web',
//             ],
//         ];

//         // If teams are enabled, add team_foreign_key
//         if ($teams) {
//             foreach ($roleData as &$role) {
//                 $role[$teamForeignKey] = 1; // Default to team ID 1; adjust as needed
//             }
//         }

//         // Create roles
//         $superAdminRole = Role::create($roleData[0]);
//         $adminRole = Role::create($roleData[1]);
//         $moderatorRole = Role::create($roleData[2]);
//         $userRole = Role::create($roleData[3]);

//         // Assign permissions to roles
//         $superAdminRole->givePermissionTo(Permission::all());
//         $adminRole->givePermissionTo([
//             'view dashboard',
//             'view analytics',
//             'view users',
//             'create users',
//             'edit users',
//             'view roles',
//             'create roles',
//             'edit roles',
//             'view permissions',
//         ]);
//         $moderatorRole->givePermissionTo([
//             'view dashboard',
//             'view users',
//             'edit users',
//         ]);
//         $userRole->givePermissionTo([
//             'view dashboard',
//         ]);

//         // Create a super admin user
//         $superAdmin = User::create([
//             'name' => 'Super Admin',
//             'email' => 'admin@example.com',
//             'password' => bcrypt('password'),
//             'email_verified_at' => now(),
//             'is_active' => true,
//         ]);

//         // Assign the super-admin role to the user
//         $superAdmin->assignRole('super-admin');

//         $this->command->info('Permissions and roles created successfully!');
//         $this->command->info('Super Admin created with email: admin@example.com and password: password');
//     }
// }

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
            // User permissions (already exists)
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
            [
                'name' => 'toggle-status users',
                'module' => 'users',
                'label' => 'Toggle User Status',
                'description' => 'Allows toggling user status',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'bulk-delete users',
                'module' => 'users',
                'label' => 'Bulk Delete Users',
                'description' => 'Allows bulk deleting users',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'resend-verification users',
                'module' => 'users',
                'label' => 'Resend User Verification',
                'description' => 'Allows resending user verification emails',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'manage staff-profile users',
                'module' => 'users',
                'label' => 'Manage Staff Profiles',
                'description' => 'Allows managing staff profiles',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Email permissions (new)
            [
                'name' => 'view emails',
                'module' => 'emails',
                'label' => 'View Emails',
                'description' => 'Allows viewing email records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create emails',
                'module' => 'emails',
                'label' => 'Create Emails',
                'description' => 'Allows creating new email records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit emails',
                'module' => 'emails',
                'label' => 'Edit Emails',
                'description' => 'Allows editing email records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete emails',
                'module' => 'emails',
                'label' => 'Delete Emails',
                'description' => 'Allows deleting email records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'send emails',
                'module' => 'emails',
                'label' => 'Send Emails',
                'description' => 'Allows sending emails',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'resend emails',
                'module' => 'emails',
                'label' => 'Resend Emails',
                'description' => 'Allows resending emails',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'cancel emails',
                'module' => 'emails',
                'label' => 'Cancel Scheduled Emails',
                'description' => 'Allows canceling scheduled emails',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'export emails',
                'module' => 'emails',
                'label' => 'Export Email Reports',
                'description' => 'Allows exporting email reports',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Email Template permissions (new)
            [
                'name' => 'view email-templates',
                'module' => 'email-templates',
                'label' => 'View Email Templates',
                'description' => 'Allows viewing email template records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create email-templates',
                'module' => 'email-templates',
                'label' => 'Create Email Templates',
                'description' => 'Allows creating new email template records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit email-templates',
                'module' => 'email-templates',
                'label' => 'Edit Email Templates',
                'description' => 'Allows editing email template records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete email-templates',
                'module' => 'email-templates',
                'label' => 'Delete Email Templates',
                'description' => 'Allows deleting email template records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'send-test email-templates',
                'module' => 'email-templates',
                'label' => 'Send Test Email Templates',
                'description' => 'Allows sending test emails from templates',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'duplicate email-templates',
                'module' => 'email-templates',
                'label' => 'Duplicate Email Templates',
                'description' => 'Allows duplicating email templates',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Role permissions (already exists)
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
            [
                'name' => 'toggle-status roles',
                'module' => 'roles',
                'label' => 'Toggle Role Status',
                'description' => 'Allows toggling role status',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'bulk-delete roles',
                'module' => 'roles',
                'label' => 'Bulk Delete Roles',
                'description' => 'Allows bulk deleting roles',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Permission permissions (already exists)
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
            [
                'name' => 'toggle-status permissions',
                'module' => 'permissions',
                'label' => 'Toggle Permission Status',
                'description' => 'Allows toggling permission status',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'bulk-delete permissions',
                'module' => 'permissions',
                'label' => 'Bulk Delete Permissions',
                'description' => 'Allows bulk deleting permissions',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Dashboard permissions (already exists)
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
            
            // System permissions (already exists)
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
            
            // Branch permissions (new)
            [
                'name' => 'view branches',
                'module' => 'branches',
                'label' => 'View Branches',
                'description' => 'Allows viewing branch records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create branches',
                'module' => 'branches',
                'label' => 'Create Branches',
                'description' => 'Allows creating new branch records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit branches',
                'module' => 'branches',
                'label' => 'Edit Branches',
                'description' => 'Allows editing branch records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete branches',
                'module' => 'branches',
                'label' => 'Delete Branches',
                'description' => 'Allows deleting branch records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'toggle-status branches',
                'module' => 'branches',
                'label' => 'Toggle Branch Status',
                'description' => 'Allows toggling branch status',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Student permissions (new)
            [
                'name' => 'view students',
                'module' => 'students',
                'label' => 'View Students',
                'description' => 'Allows viewing student records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create students',
                'module' => 'students',
                'label' => 'Create Students',
                'description' => 'Allows creating new student records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit students',
                'module' => 'students',
                'label' => 'Edit Students',
                'description' => 'Allows editing student records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete students',
                'module' => 'students',
                'label' => 'Delete Students',
                'description' => 'Allows deleting student records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'toggle-status students',
                'module' => 'students',
                'label' => 'Toggle Student Status',
                'description' => 'Allows toggling student status',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Course permissions (new)
            [
                'name' => 'view courses',
                'module' => 'courses',
                'label' => 'View Courses',
                'description' => 'Allows viewing course records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create courses',
                'module' => 'courses',
                'label' => 'Create Courses',
                'description' => 'Allows creating new course records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit courses',
                'module' => 'courses',
                'label' => 'Edit Courses',
                'description' => 'Allows editing course records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete courses',
                'module' => 'courses',
                'label' => 'Delete Courses',
                'description' => 'Allows deleting course records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'toggle-status courses',
                'module' => 'courses',
                'label' => 'Toggle Course Status',
                'description' => 'Allows toggling course status',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'restore courses',
                'module' => 'courses',
                'label' => 'Restore Courses',
                'description' => 'Allows restoring deleted courses',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'force-delete courses',
                'module' => 'courses',
                'label' => 'Force Delete Courses',
                'description' => 'Allows permanently deleting courses',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'bulk-restore courses',
                'module' => 'courses',
                'label' => 'Bulk Restore Courses',
                'description' => 'Allows bulk restoring courses',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'bulk-delete courses',
                'module' => 'courses',
                'label' => 'Bulk Delete Courses',
                'description' => 'Allows bulk deleting courses',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Group permissions (new)
            [
                'name' => 'view groups',
                'module' => 'groups',
                'label' => 'View Groups',
                'description' => 'Allows viewing group records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create groups',
                'module' => 'groups',
                'label' => 'Create Groups',
                'description' => 'Allows creating new group records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit groups',
                'module' => 'groups',
                'label' => 'Edit Groups',
                'description' => 'Allows editing group records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete groups',
                'module' => 'groups',
                'label' => 'Delete Groups',
                'description' => 'Allows deleting group records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'toggle-status groups',
                'module' => 'groups',
                'label' => 'Toggle Group Status',
                'description' => 'Allows toggling group status',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'restore groups',
                'module' => 'groups',
                'label' => 'Restore Groups',
                'description' => 'Allows restoring deleted groups',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'force-delete groups',
                'module' => 'groups',
                'label' => 'Force Delete Groups',
                'description' => 'Allows permanently deleting groups',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'empty-trash groups',
                'module' => 'groups',
                'label' => 'Empty Group Trash',
                'description' => 'Allows emptying group trash',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'enroll groups',
                'module' => 'groups',
                'label' => 'Enroll Students in Groups',
                'description' => 'Allows enrolling students in groups',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'remove-student groups',
                'module' => 'groups',
                'label' => 'Remove Students from Groups',
                'description' => 'Allows removing students from groups',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'bulk-restore groups',
                'module' => 'groups',
                'label' => 'Bulk Restore Groups',
                'description' => 'Allows bulk restoring groups',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'bulk-delete groups',
                'module' => 'groups',
                'label' => 'Bulk Delete Groups',
                'description' => 'Allows bulk deleting groups',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Group Member permissions (new)
            [
                'name' => 'view group-members',
                'module' => 'group-members',
                'label' => 'View Group Members',
                'description' => 'Allows viewing group member records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create group-members',
                'module' => 'group-members',
                'label' => 'Create Group Members',
                'description' => 'Allows creating new group member records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit group-members',
                'module' => 'group-members',
                'label' => 'Edit Group Members',
                'description' => 'Allows editing group member records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete group-members',
                'module' => 'group-members',
                'label' => 'Delete Group Members',
                'description' => 'Allows deleting group member records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'leave group-members',
                'module' => 'group-members',
                'label' => 'Leave Groups',
                'description' => 'Allows leaving groups',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'complete group-members',
                'module' => 'group-members',
                'label' => 'Complete Group Membership',
                'description' => 'Allows completing group membership',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'suspend group-members',
                'module' => 'group-members',
                'label' => 'Suspend Group Members',
                'description' => 'Allows suspending group members',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'reactivate group-members',
                'module' => 'group-members',
                'label' => 'Reactivate Group Members',
                'description' => 'Allows reactivating group members',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Group Schedule permissions (new)
            [
                'name' => 'view group-schedules',
                'module' => 'group-schedules',
                'label' => 'View Group Schedules',
                'description' => 'Allows viewing group schedule records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create group-schedules',
                'module' => 'group-schedules',
                'label' => 'Create Group Schedules',
                'description' => 'Allows creating new group schedule records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit group-schedules',
                'module' => 'group-schedules',
                'label' => 'Edit Group Schedules',
                'description' => 'Allows editing group schedule records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete group-schedules',
                'module' => 'group-schedules',
                'label' => 'Delete Group Schedules',
                'description' => 'Allows deleting group schedule records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Lecture permissions (new)
            [
                'name' => 'view lectures',
                'module' => 'lectures',
                'label' => 'View Lectures',
                'description' => 'Allows viewing lecture records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create lectures',
                'module' => 'lectures',
                'label' => 'Create Lectures',
                'description' => 'Allows creating new lecture records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit lectures',
                'module' => 'lectures',
                'label' => 'Edit Lectures',
                'description' => 'Allows editing lecture records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete lectures',
                'module' => 'lectures',
                'label' => 'Delete Lectures',
                'description' => 'Allows deleting lecture records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'mark-delivered lectures',
                'module' => 'lectures',
                'label' => 'Mark Lectures as Delivered',
                'description' => 'Allows marking lectures as delivered',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'evaluate-students lectures',
                'module' => 'lectures',
                'label' => 'Evaluate Students in Lectures',
                'description' => 'Allows evaluating students in lectures',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Partner permissions (new)
            [
                'name' => 'view partners',
                'module' => 'partners',
                'label' => 'View Partners',
                'description' => 'Allows viewing partner records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create partners',
                'module' => 'partners',
                'label' => 'Create Partners',
                'description' => 'Allows creating new partner records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit partners',
                'module' => 'partners',
                'label' => 'Edit Partners',
                'description' => 'Allows editing partner records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete partners',
                'module' => 'partners',
                'label' => 'Delete Partners',
                'description' => 'Allows deleting partner records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            
            // Lead permissions (new)
            [
                'name' => 'view leads',
                'module' => 'leads',
                'label' => 'View Leads',
                'description' => 'Allows viewing lead records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'create leads',
                'module' => 'leads',
                'label' => 'Create Leads',
                'description' => 'Allows creating new lead records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'edit leads',
                'module' => 'leads',
                'label' => 'Edit Leads',
                'description' => 'Allows editing lead records',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'delete leads',
                'module' => 'leads',
                'label' => 'Delete Leads',
                'description' => 'Allows deleting lead records',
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
                'name' => 'administrator',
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
            [
                'name' => 'instructor',
                'label' => 'Instructor',
                'description' => 'Has minimal access to the system',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => 'manager',
                'label' => 'Manager',
                'description' => 'Has managerial access to the system',
                'is_active' => true,
                'guard_name' => 'web',
            ]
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
        $instructorRole = Role::create($roleData[4]);
        $managerRole = Role::create($roleData[5]);

        // Assign permissions to roles
        $superAdminRole->givePermissionTo(Permission::all());
        
        // Admin permissions
        $adminRole->givePermissionTo([
            'view dashboard',
            'view analytics',
            'view users',
            'create users',
            'edit users',
            'toggle-status users',
            'bulk-delete users',
            'resend-verification users',
            'manage staff-profile users',
            'view roles',
            'create roles',
            'edit roles',
            'toggle-status roles',
            'bulk-delete roles',
            'view permissions',
            'view emails',
            'create emails',
            'edit emails',
            'delete emails',
            'send emails',
            'resend emails',
            'cancel emails',
            'export emails',
            'view email-templates',
            'create email-templates',
            'edit email-templates',
            'delete email-templates',
            'send-test email-templates',
            'duplicate email-templates',
            'view branches',
            'create branches',
            'edit branches',
            'delete branches',
            'toggle-status branches',
            'view students',
            'create students',
            'edit students',
            'delete students',
            'toggle-status students',
            'view courses',
            'create courses',
            'edit courses',
            'delete courses',
            'toggle-status courses',
            'restore courses',
            'force-delete courses',
            'bulk-restore courses',
            'bulk-delete courses',
            'view groups',
            'create groups',
            'edit groups',
            'delete groups',
            'toggle-status groups',
            'restore groups',
            'force-delete groups',
            'empty-trash groups',
            'enroll groups',
            'remove-student groups',
            'bulk-restore groups',
            'bulk-delete groups',
            'view group-members',
            'create group-members',
            'edit group-members',
            'delete group-members',
            'leave group-members',
            'complete group-members',
            'suspend group-members',
            'reactivate group-members',
            'view group-schedules',
            'create group-schedules',
            'edit group-schedules',
            'delete group-schedules',
            'view lectures',
            'create lectures',
            'edit lectures',
            'delete lectures',
            'mark-delivered lectures',
            'evaluate-students lectures',
            'view partners',
            'create partners',
            'edit partners',
            'delete partners',
            'view leads',
            'create leads',
            'edit leads',
            'delete leads',
        ]);
        
        // Moderator permissions
        $moderatorRole->givePermissionTo([
            'view dashboard',
            'view users',
            'edit users',
            'toggle-status users',
            'view students',
            'edit students',
            'toggle-status students',
            'view courses',
            'view groups',
            'view group-members',
            'view group-schedules',
            'view lectures',
            'mark-delivered lectures',
            'evaluate-students lectures',
            'view partners',
            'view leads',
            'edit leads',
        ]);
        
        // User permissions
        $userRole->givePermissionTo([
            'view dashboard',
            'view courses',
            'view groups',
            'view group-members',
            'view group-schedules',
            'view lectures',
        ]);

        // Instructor permissions
        $instructorRole->givePermissionTo([
            'view dashboard',
            'view courses',
            'view groups',
            'view group-members',
            'view group-schedules',
            'view lectures',
            'mark-delivered lectures',
            'evaluate-students lectures',
        ]);

        // Manager permissions
        $managerRole->givePermissionTo([
            'view dashboard',
            'view analytics',
            'view users',
            'create users',
            'edit users',   
            'view students',
            'create students',
            'edit students',
            'view courses',
            'create courses',
            'edit courses',
            'view groups',
            'create groups',
            'edit groups',
            'view group-members',
            'create group-members',
            'edit group-members',
            'view group-schedules',
            'create group-schedules',
            'edit group-schedules',
        ]);

        // Create a super admin user
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // Assign the super-admin role to the user
        $superAdmin->assignRole('super-admin');

        $this->command->info('Permissions and roles created successfully!');
        $this->command->info('Super Admin created with email: admin@example.com and password: password');
    }
}