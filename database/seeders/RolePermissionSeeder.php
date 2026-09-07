<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Use slugified names to match the roles created in RolesSeeder
        $roleAssignments = [
            'super-administrator' => Permission::all(),
            'administrator' => [
                'view-dashboard', 'view-analytics',
                'view-users', 'view-user-details', 'create-users', 'edit-users', 'toggle-user-status', 'bulk-delete-users', 'resend-user-verification', 'manage-staff-profiles',
                'view-roles', 'create-roles', 'edit-roles',
                'view-permissions',
                'view-emails', 'create-emails', 'edit-emails', 'delete-emails', 'send-emails', 'resend-emails', 'cancel-scheduled-emails', 'export-email-reports',
                'view-email-templates', 'create-email-templates', 'edit-email-templates', 'delete-email-templates', 'send-test-email-templates', 'duplicate-email-templates',
                'view-branches', 'create-branches', 'edit-branches', 'delete-branches', 'toggle-branch-status',
                'view-students', 'create-students', 'edit-students', 'delete-students', 'toggle-student-status',
                'view-courses', 'create-courses', 'edit-courses', 'delete-courses', 'toggle-course-status', 'restore-courses', 'force-delete-courses', 'bulk-restore-courses', 'bulk-delete-courses',
                'view-groups', 'create-groups', 'edit-groups', 'delete-groups', 'toggle-group-status', 'restore-groups', 'force-delete-groups', 'empty-group-trash', 'enroll-students-in-groups', 'remove-students-from-groups', 'bulk-restore-groups', 'bulk-delete-groups',
                'view-group-members', 'create-group-members', 'edit-group-members', 'delete-group-members', 'leave-groups', 'complete-group-membership', 'suspend-group-members', 'reactivate-group-members',
                'view-group-schedules', 'create-group-schedules', 'edit-group-schedules', 'delete-group-schedules',
                'view-lectures', 'create-lectures', 'edit-lectures', 'delete-lectures', 'mark-lectures-as-delivered', 'evaluate-students-in-lectures',
                'view-partners', 'create-partners', 'edit-partners', 'delete-partners',
                'view-leads', 'create-leads', 'edit-leads', 'delete-leads',
            ],
            'moderator' => [
                'view-dashboard', 'view-users', 'view-user-details', 'edit-users', 'toggle-user-status',
                'view-students', 'edit-students', 'toggle-student-status',
                'view-courses', 'view-groups', 'view-group-members', 'view-group-schedules',
                'view-lectures', 'mark-lectures-as-delivered', 'evaluate-students-in-lectures',
                'view-partners', 'view-leads', 'edit-leads',
            ],
            'user' => [
                'view-dashboard', 'view-courses', 'view-groups', 'view-group-members', 'view-group-schedules', 'view-lectures',
            ],
            'instructor' => [
                'view-dashboard', 'view-courses', 'view-groups', 'view-group-members', 'view-group-schedules', 'view-lectures',
                'mark-lectures-as-delivered', 'evaluate-students-in-lectures',
            ],
            'manager' => [
                'view-dashboard', 'view-analytics',
                'view-users', 'view-user-details', 'create-users', 'edit-users',
                'view-students', 'create-students', 'edit-students',
                'view-courses', 'create-courses', 'edit-courses',
                'view-groups', 'create-groups', 'edit-groups',
                'view-group-members', 'create-group-members', 'edit-group-members',
                'view-group-schedules', 'create-group-schedules', 'edit-group-schedules',
            ],
        ];

        foreach ($roleAssignments as $roleName => $permissions) {
            $role = Role::where('name', $roleName)->first();

            if (!$role) {
                $this->command->warn("⚠️ Role '{$roleName}' not found. Skipping permission assignment.");
                continue;
            }

            // givePermissionTo safely ignores permissions the role already has
            $role->givePermissionTo($permissions);
            $this->command->info("✅ Permissions successfully synced/assigned to: {$roleName}");
        }

        // Create default Super Admin user if not exists (Idempotent)
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        if (!$superAdmin->hasRole('super-administrator')) {
            $superAdmin->assignRole('super-administrator');
            $this->command->info('👑 Super Admin role assigned to admin@example.com');
        } else {
            $this->command->info('👑 Super Admin already has the correct role.');
        }

        $this->command->info('📧 Super Admin Credentials: admin@example.com / password');
    }
}