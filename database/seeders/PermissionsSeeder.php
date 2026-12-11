<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // User permissions
            ['name' => Str::slug('View Users'), 'module' => 'users', 'label' => 'View Users', 'description' => 'Allows viewing user records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('View User Details'), 'module' => 'users', 'label' => 'View User Details', 'description' => 'Allows viewing detailed user information', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Users'), 'module' => 'users', 'label' => 'Create Users', 'description' => 'Allows creating new user records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Users'), 'module' => 'users', 'label' => 'Edit Users', 'description' => 'Allows editing user records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Users'), 'module' => 'users', 'label' => 'Delete Users', 'description' => 'Allows deleting user records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Toggle User Status'), 'module' => 'users', 'label' => 'Toggle User Status', 'description' => 'Allows toggling user status', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Bulk Delete Users'), 'module' => 'users', 'label' => 'Bulk Delete Users', 'description' => 'Allows bulk deleting users', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Resend User Verification'), 'module' => 'users', 'label' => 'Resend User Verification', 'description' => 'Allows resending user verification emails', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Manage Staff Profiles'), 'module' => 'users', 'label' => 'Manage Staff Profiles', 'description' => 'Allows managing staff profiles', 'is_active' => true, 'guard_name' => 'web'],

            // Email permissions
            ['name' => Str::slug('View Emails'), 'module' => 'emails', 'label' => 'View Emails', 'description' => 'Allows viewing email records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Emails'), 'module' => 'emails', 'label' => 'Create Emails', 'description' => 'Allows creating new email records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Emails'), 'module' => 'emails', 'label' => 'Edit Emails', 'description' => 'Allows editing email records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Emails'), 'module' => 'emails', 'label' => 'Delete Emails', 'description' => 'Allows deleting email records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Send Emails'), 'module' => 'emails', 'label' => 'Send Emails', 'description' => 'Allows sending emails', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Resend Emails'), 'module' => 'emails', 'label' => 'Resend Emails', 'description' => 'Allows resending emails', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Cancel Scheduled Emails'), 'module' => 'emails', 'label' => 'Cancel Scheduled Emails', 'description' => 'Allows canceling scheduled emails', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Export Email Reports'), 'module' => 'emails', 'label' => 'Export Email Reports', 'description' => 'Allows exporting email reports', 'is_active' => true, 'guard_name' => 'web'],

            // Email Template permissions
            ['name' => Str::slug('View Email Templates'), 'module' => 'email-templates', 'label' => 'View Email Templates', 'description' => 'Allows viewing email template records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Email Templates'), 'module' => 'email-templates', 'label' => 'Create Email Templates', 'description' => 'Allows creating new email template records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Email Templates'), 'module' => 'email-templates', 'label' => 'Edit Email Templates', 'description' => 'Allows editing email template records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Email Templates'), 'module' => 'email-templates', 'label' => 'Delete Email Templates', 'description' => 'Allows deleting email template records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Send Test Email Templates'), 'module' => 'email-templates', 'label' => 'Send Test Email Templates', 'description' => 'Allows sending test emails from templates', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Duplicate Email Templates'), 'module' => 'email-templates', 'label' => 'Duplicate Email Templates', 'description' => 'Allows duplicating email templates', 'is_active' => true, 'guard_name' => 'web'],

            // Role permissions
            ['name' => Str::slug('View Roles'), 'module' => 'roles', 'label' => 'View Roles', 'description' => 'Allows viewing role records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Roles'), 'module' => 'roles', 'label' => 'Create Roles', 'description' => 'Allows creating new role records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Roles'), 'module' => 'roles', 'label' => 'Edit Roles', 'description' => 'Allows editing role records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Roles'), 'module' => 'roles', 'label' => 'Delete Roles', 'description' => 'Allows deleting role records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('View Role Details'), 'module' => 'roles', 'label' => 'View Role Details', 'description' => 'Allows viewing role details', 'is_active' => true, 'guard_name' => 'web'],

            // Permission permissions
            ['name' => Str::slug('View Permissions'), 'module' => 'permissions', 'label' => 'View Permissions', 'description' => 'Allows viewing permission records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Permissions'), 'module' => 'permissions', 'label' => 'Create Permissions', 'description' => 'Allows creating new permission records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Permissions'), 'module' => 'permissions', 'label' => 'Edit Permissions', 'description' => 'Allows editing permission records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Permissions'), 'module' => 'permissions', 'label' => 'Delete Permissions', 'description' => 'Allows deleting permission records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Toggle Permission Status'), 'module' => 'permissions', 'label' => 'Toggle Permission Status', 'description' => 'Allows toggling permission status', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Bulk Delete Permissions'), 'module' => 'permissions', 'label' => 'Bulk Delete Permissions', 'description' => 'Allows bulk deleting permissions', 'is_active' => true, 'guard_name' => 'web'],

            // Dashboard permissions
            ['name' => Str::slug('View Dashboard'), 'module' => 'dashboard', 'label' => 'View Dashboard', 'description' => 'Allows viewing the dashboard', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('View Analytics'), 'module' => 'dashboard', 'label' => 'View Analytics', 'description' => 'Allows viewing analytics data', 'is_active' => true, 'guard_name' => 'web'],

            // System permissions
            ['name' => Str::slug('Manage Settings'), 'module' => 'system', 'label' => 'Manage Settings', 'description' => 'Allows managing system settings', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('View Logs'), 'module' => 'system', 'label' => 'View Logs', 'description' => 'Allows viewing system logs', 'is_active' => true, 'guard_name' => 'web'],

            // Branch permissions
            ['name' => Str::slug('View Branches'), 'module' => 'branches', 'label' => 'View Branches', 'description' => 'Allows viewing branch records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Branches'), 'module' => 'branches', 'label' => 'Create Branches', 'description' => 'Allows creating new branch records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Branches'), 'module' => 'branches', 'label' => 'Edit Branches', 'description' => 'Allows editing branch records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Branches'), 'module' => 'branches', 'label' => 'Delete Branches', 'description' => 'Allows deleting branch records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Toggle Branch Status'), 'module' => 'branches', 'label' => 'Toggle Branch Status', 'description' => 'Allows toggling branch status', 'is_active' => true, 'guard_name' => 'web'],

            // Student permissions
            ['name' => Str::slug('View Students'), 'module' => 'students', 'label' => 'View Students', 'description' => 'Allows viewing student records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Students'), 'module' => 'students', 'label' => 'Create Students', 'description' => 'Allows creating new student records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Students'), 'module' => 'students', 'label' => 'Edit Students', 'description' => 'Allows editing student records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Students'), 'module' => 'students', 'label' => 'Delete Students', 'description' => 'Allows deleting student records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Toggle Student Status'), 'module' => 'students', 'label' => 'Toggle Student Status', 'description' => 'Allows toggling student status', 'is_active' => true, 'guard_name' => 'web'],

            // Course permissions
            ['name' => Str::slug('View Courses'), 'module' => 'courses', 'label' => 'View Courses', 'description' => 'Allows viewing course records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Courses'), 'module' => 'courses', 'label' => 'Create Courses', 'description' => 'Allows creating new course records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Courses'), 'module' => 'courses', 'label' => 'Edit Courses', 'description' => 'Allows editing course records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Courses'), 'module' => 'courses', 'label' => 'Delete Courses', 'description' => 'Allows deleting course records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Toggle Course Status'), 'module' => 'courses', 'label' => 'Toggle Course Status', 'description' => 'Allows toggling course status', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Restore Courses'), 'module' => 'courses', 'label' => 'Restore Courses', 'description' => 'Allows restoring deleted courses', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Force Delete Courses'), 'module' => 'courses', 'label' => 'Force Delete Courses', 'description' => 'Allows permanently deleting courses', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Bulk Restore Courses'), 'module' => 'courses', 'label' => 'Bulk Restore Courses', 'description' => 'Allows bulk restoring courses', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Bulk Delete Courses'), 'module' => 'courses', 'label' => 'Bulk Delete Courses', 'description' => 'Allows bulk deleting courses', 'is_active' => true, 'guard_name' => 'web'],

            // Group permissions
            ['name' => Str::slug('View Groups'), 'module' => 'groups', 'label' => 'View Groups', 'description' => 'Allows viewing group records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Groups'), 'module' => 'groups', 'label' => 'Create Groups', 'description' => 'Allows creating new group records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Groups'), 'module' => 'groups', 'label' => 'Edit Groups', 'description' => 'Allows editing group records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Groups'), 'module' => 'groups', 'label' => 'Delete Groups', 'description' => 'Allows deleting group records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Toggle Group Status'), 'module' => 'groups', 'label' => 'Toggle Group Status', 'description' => 'Allows toggling group status', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Restore Groups'), 'module' => 'groups', 'label' => 'Restore Groups', 'description' => 'Allows restoring deleted groups', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Force Delete Groups'), 'module' => 'groups', 'label' => 'Force Delete Groups', 'description' => 'Allows permanently deleting groups', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Empty Group Trash'), 'module' => 'groups', 'label' => 'Empty Group Trash', 'description' => 'Allows emptying group trash', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Enroll Students in Groups'), 'module' => 'groups', 'label' => 'Enroll Students in Groups', 'description' => 'Allows enrolling students in groups', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Remove Students from Groups'), 'module' => 'groups', 'label' => 'Remove Students from Groups', 'description' => 'Allows removing students from groups', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Bulk Restore Groups'), 'module' => 'groups', 'label' => 'Bulk Restore Groups', 'description' => 'Allows bulk restoring groups', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Bulk Delete Groups'), 'module' => 'groups', 'label' => 'Bulk Delete Groups', 'description' => 'Allows bulk deleting groups', 'is_active' => true, 'guard_name' => 'web'],

            // Group Member permissions
            ['name' => Str::slug('View Group Members'), 'module' => 'group-members', 'label' => 'View Group Members', 'description' => 'Allows viewing group member records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Group Members'), 'module' => 'group-members', 'label' => 'Create Group Members', 'description' => 'Allows creating new group member records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Group Members'), 'module' => 'group-members', 'label' => 'Edit Group Members', 'description' => 'Allows editing group member records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Group Members'), 'module' => 'group-members', 'label' => 'Delete Group Members', 'description' => 'Allows deleting group member records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Leave Groups'), 'module' => 'group-members', 'label' => 'Leave Groups', 'description' => 'Allows leaving groups', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Complete Group Membership'), 'module' => 'group-members', 'label' => 'Complete Group Membership', 'description' => 'Allows completing group membership', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Suspend Group Members'), 'module' => 'group-members', 'label' => 'Suspend Group Members', 'description' => 'Allows suspending group members', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Reactivate Group Members'), 'module' => 'group-members', 'label' => 'Reactivate Group Members', 'description' => 'Allows reactivating group members', 'is_active' => true, 'guard_name' => 'web'],

            // Group Schedule permissions
            ['name' => Str::slug('View Group Schedules'), 'module' => 'group-schedules', 'label' => 'View Group Schedules', 'description' => 'Allows viewing group schedule records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Group Schedules'), 'module' => 'group-schedules', 'label' => 'Create Group Schedules', 'description' => 'Allows creating new group schedule records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Group Schedules'), 'module' => 'group-schedules', 'label' => 'Edit Group Schedules', 'description' => 'Allows editing group schedule records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Group Schedules'), 'module' => 'group-schedules', 'label' => 'Delete Group Schedules', 'description' => 'Allows deleting group schedule records', 'is_active' => true, 'guard_name' => 'web'],

            // Lecture permissions
            ['name' => Str::slug('View Lectures'), 'module' => 'lectures', 'label' => 'View Lectures', 'description' => 'Allows viewing lecture records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Lectures'), 'module' => 'lectures', 'label' => 'Create Lectures', 'description' => 'Allows creating new lecture records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Lectures'), 'module' => 'lectures', 'label' => 'Edit Lectures', 'description' => 'Allows editing lecture records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Lectures'), 'module' => 'lectures', 'label' => 'Delete Lectures', 'description' => 'Allows deleting lecture records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Mark Lectures as Delivered'), 'module' => 'lectures', 'label' => 'Mark Lectures as Delivered', 'description' => 'Allows marking lectures as delivered', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Evaluate Students in Lectures'), 'module' => 'lectures', 'label' => 'Evaluate Students in Lectures', 'description' => 'Allows evaluating students in lectures', 'is_active' => true, 'guard_name' => 'web'],

            // Partner permissions
            ['name' => Str::slug('View Partners'), 'module' => 'partners', 'label' => 'View Partners', 'description' => 'Allows viewing partner records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Partners'), 'module' => 'partners', 'label' => 'Create Partners', 'description' => 'Allows creating new partner records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Partners'), 'module' => 'partners', 'label' => 'Edit Partners', 'description' => 'Allows editing partner records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Partners'), 'module' => 'partners', 'label' => 'Delete Partners', 'description' => 'Allows deleting partner records', 'is_active' => true, 'guard_name' => 'web'],

            // Lead permissions
            ['name' => Str::slug('View Leads'), 'module' => 'leads', 'label' => 'View Leads', 'description' => 'Allows viewing lead records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Leads'), 'module' => 'leads', 'label' => 'Create Leads', 'description' => 'Allows creating new lead records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Leads'), 'module' => 'leads', 'label' => 'Edit Leads', 'description' => 'Allows editing lead records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Leads'), 'module' => 'leads', 'label' => 'Delete Leads', 'description' => 'Allows deleting lead records', 'is_active' => true, 'guard_name' => 'web'],

            // Installments Permissions
            ['name' => Str::slug('View Installments'), 'module' => 'installments', 'label' => 'View Installments', 'description' => 'Allows viewing installment records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Installments'), 'module' => 'installments', 'label' => 'Create Installments', 'description' => 'Allows creating new installment records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Installments'), 'module' => 'installments', 'label' => 'Edit Installments', 'description' => 'Allows editing installment records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Installments'), 'module' => 'installments', 'label' => 'Delete Installments', 'description' => 'Allows deleting installment records', 'is_active' => true, 'guard_name' => 'web'],

            // Marketing Campaign Permissions
            ['name' => Str::slug('View Marketing Campaigns'), 'module' => 'marketing_campaigns', 'label' => 'View Marketing Campaign', 'description' => 'Allows viewing marketing campaign records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Marketing Campaigns'), 'module' => 'marketing_campaigns', 'label' => 'Create Marketing Campaign', 'description' => 'Allows creating marketing campaign records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Marketing Campaigns'), 'module' => 'marketing_campaigns', 'label' => 'Edit Marketing Campaign', 'description' => 'Allows editing marketing campaign records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Marketing Campaigns'), 'module' => 'marketing_campaigns', 'label' => 'Delete Marketing Campaign', 'description' => 'Allows deleting marketing campaign records', 'is_active' => true, 'guard_name' => 'web'],

            // Backup Permissions
            ['name' => Str::slug('View Backups'), 'module' => 'backups', 'label' => 'View Backups', 'description' => 'Allows viewing backup records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Backups'), 'module' => 'backups', 'label' => 'Create Backups', 'description' => 'Allows creating backup records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Backups'), 'module' => 'backups', 'label' => 'Delete Backups', 'description' => 'Allows deleting backup records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Download Backups'), 'module' => 'backups', 'label' => 'Download Backups', 'description' => 'Allows downloading backup records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Restore Backups'), 'module' => 'backups', 'label' => 'Restore Backups', 'description' => 'Allows restoring backup records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Recover Backups'), 'module' => 'backups', 'label' => 'Recover Backups', 'description' => 'Allows recovering backup records', 'is_active' => true, 'guard_name' => 'web'],

            // Lead Source Permissions
            ['name' => Str::slug('View Lead Sources'), 'module' => 'lead_sources', 'label' => 'View Lead Sources', 'description' => 'Allows viewing lead source records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Create Lead Sources'), 'module' => 'lead_sources', 'label' => 'Create Lead Sources', 'description' => 'Allows creating lead source records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Edit Lead Sources'), 'module' => 'lead_sources', 'label' => 'Edit Lead Sources', 'description' => 'Allows editing lead source records', 'is_active' => true, 'guard_name' => 'web'],
            ['name' => Str::slug('Delete Lead Sources'), 'module' => 'lead_sources', 'label' => 'Delete Lead Sources', 'description' => 'Allows deleting lead source records', 'is_active' => true, 'guard_name' => 'web'],

            // Student Balance Deposit
            ['name' => Str::slug('Deposit Student Balance'), 'module' => 'student_balance', 'label' => 'Deposit Student Balance', 'description' => 'Allows depositing funds into student accounts', 'is_active' => true, 'guard_name' => 'web'],


            [
                'name' => Str::slug('Transfer Group Members'),
                'module' => 'transfers', // يمكنك تغييرها إلى 'group_members' ليتوافق مع تسمية الوحدات الأخرى في نظامك
                'label' => 'Transfer Group Members',
                'description' => 'Allows transferring a student from one group to another within the same course',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => Str::slug('Transfer With Reprice'),
                'module' => 'transfers',
                'label' => 'Transfer With Reprice',
                'description' => 'Allows recalculating the price and applying new discounts when transferring a student to a new group',
                'is_active' => true,
                'guard_name' => 'web',
            ],
            [
                'name' => Str::slug('Transfer Over Capacity'),
                'module' => 'transfers',
                'label' => 'Transfer Over Capacity',
                'description' => 'Allows transferring a student to a group even if it has reached its maximum capacity (override)',
                'is_active' => true,
                'guard_name' => 'web',
            ]


        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                [
                    'name' => $permission['name'],
                    'guard_name' => $permission['guard_name'],
                ],
                $permission
            );
        }

        $permissionNames = [];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                [
                    'name' => $permission['name'],
                    'guard_name' => $permission['guard_name'],
                ],
                $permission
            );

            // نجمع أسماء الصلاحيات لاستخدامها لاحقاً
            $permissionNames[] = $permission['name'];
        }

        // ---------------------------------------------------------
        // التأكد من أن دور Super Administrator يملك جميع الصلاحيات
        // ---------------------------------------------------------
        $superAdminRole = Role::where('name', 'super-administrator')->first();

        if ($superAdminRole) {
            // دالة givePermissionTo ذكية وآمنة للبرودكشن:
            // تتجاهل الصلاحيات الموجودة مسبقاً وتضيف فقط الناقصة دون إلقاء أخطاء تكرار.
            $superAdminRole->givePermissionTo($permissionNames);
            $this->command->info('✅ Super Administrator role verified and granted all permissions.');
        } else {
            $this->command->warn('⚠️ Super Administrator role not found.');
        }

        $this->command->info('✅ Permissions validated and created successfully!');
        $this->command->info('📊 Total Permissions: ' . Permission::count());
    }
}
