<?php

namespace App\Enums;

enum Permission: string
{
    // Users
    case VIEW_USERS = 'view-users';
    case VIEW_USER_DETAILS = 'view-user-details';
    case CREATE_USERS = 'create-users';
    case EDIT_USERS = 'edit-users';
    case DELETE_USERS = 'delete-users';
    case RESEND_USER_VERIFICATION = 'resend-user-verification';
    case MANAGE_STAFF_PROFILES = 'manage-staff-profiles';

    // Roles
    case VIEW_ROLES = 'view-roles';
    case VIEW_ROLE_DETAILS = 'view-role-details';
    case CREATE_ROLES = 'create-roles';
    case EDIT_ROLES = 'edit-roles';
    case DELETE_ROLES = 'delete-roles';

    // Permissions
    case VIEW_PERMISSIONS = 'view-permissions';
    case CREATE_PERMISSIONS = 'create-permissions';
    case EDIT_PERMISSIONS = 'edit-permissions';
    case DELETE_PERMISSIONS = 'delete-permissions';
    case TOGGLE_PERMISSION_STATUS = 'toggle-permission-status';
    case BULK_DELETE_PERMISSIONS = 'bulk-delete-permissions';

    // Emails
    case VIEW_EMAILS = 'view-emails';
    case CREATE_EMAILS = 'create-emails';
    case EDIT_EMAILS = 'edit-emails';
    case DELETE_EMAILS = 'delete-emails';
    case SEND_EMAILS = 'send-emails';
    case RESEND_EMAILS = 'resend-emails';
    case CANCEL_SCHEDULED_EMAILS = 'cancel-scheduled-emails';
    case EXPORT_EMAIL_REPORTS = 'export-email-reports';

    // Email Templates
    case VIEW_EMAIL_TEMPLATES = 'view-email-templates';
    case CREATE_EMAIL_TEMPLATES = 'create-email-templates';
    case EDIT_EMAIL_TEMPLATES = 'edit-email-templates';
    case DELETE_EMAIL_TEMPLATES = 'delete-email-templates';
    case SEND_TEST_EMAIL_TEMPLATES = 'send-test-email-templates';
    case DUPLICATE_EMAIL_TEMPLATES = 'duplicate-email-templates';

    // Branches
    case VIEW_BRANCHES = 'view-branches';
    case CREATE_BRANCHES = 'create-branches';
    case EDIT_BRANCHES = 'edit-branches';
    case DELETE_BRANCHES = 'delete-branches';
    case TOGGLE_BRANCH_STATUS = 'toggle-branch-status';

    // Students
    case VIEW_STUDENTS = 'view-students';
    case CREATE_STUDENTS = 'create-students';
    case EDIT_STUDENTS = 'edit-students';
    case DELETE_STUDENTS = 'delete-students';
    case TOGGLE_STUDENT_STATUS = 'toggle-student-status';

    // Courses
    case VIEW_COURSES = 'view-courses';
    case CREATE_COURSES = 'create-courses';
    case EDIT_COURSES = 'edit-courses';
    case DELETE_COURSES = 'delete-courses';
    case TOGGLE_COURSE_STATUS = 'toggle-course-status';
    case RESTORE_COURSES = 'restore-courses';
    case FORCE_DELETE_COURSES = 'force-delete-courses';
    case BULK_RESTORE_COURSES = 'bulk-restore-courses';
    case BULK_DELETE_COURSES = 'bulk-delete-courses';

    // Groups
    case VIEW_GROUPS = 'view-groups';
    case CREATE_GROUPS = 'create-groups';
    case EDIT_GROUPS = 'edit-groups';
    case DELETE_GROUPS = 'delete-groups';
    case TOGGLE_GROUP_STATUS = 'toggle-group-status';
    case RESTORE_GROUPS = 'restore-groups';
    case FORCE_DELETE_GROUPS = 'force-delete-groups';
    case EMPTY_GROUP_TRASH = 'empty-group-trash';
    case ENROLL_STUDENTS_IN_GROUPS = 'enroll-students-in-groups';
    case REMOVE_STUDENTS_FROM_GROUPS = 'remove-students-from-groups';
    case BULK_RESTORE_GROUPS = 'bulk-restore-groups';
    case BULK_DELETE_GROUPS = 'bulk-delete-groups';

    // Group Members
    case VIEW_GROUP_MEMBERS = 'view-group-members';
    case CREATE_GROUP_MEMBERS = 'create-group-members';
    case EDIT_GROUP_MEMBERS = 'edit-group-members';
    case DELETE_GROUP_MEMBERS = 'delete-group-members';
    case LEAVE_GROUPS = 'leave-groups';
    case COMPLETE_GROUP_MEMBERSHIP = 'complete-group-membership';
    case SUSPEND_GROUP_MEMBERS = 'suspend-group-members';
    case REACTIVATE_GROUP_MEMBERS = 'reactivate-group-members';

    // Group Schedules
    case VIEW_GROUP_SCHEDULES = 'view-group-schedules';
    case CREATE_GROUP_SCHEDULES = 'create-group-schedules';
    case EDIT_GROUP_SCHEDULES = 'edit-group-schedules';
    case DELETE_GROUP_SCHEDULES = 'delete-group-schedules';

    // Lectures
    case VIEW_LECTURES = 'view-lectures';
    case CREATE_LECTURES = 'create-lectures';
    case EDIT_LECTURES = 'edit-lectures';
    case DELETE_LECTURES = 'delete-lectures';
    case MARK_LECTURES_AS_DELIVERED = 'mark-lectures-as-delivered';
    case EVALUATE_STUDENTS_IN_LECTURES = 'evaluate-students-in-lectures';

    // Partners
    case VIEW_PARTNERS = 'view-partners';
    case CREATE_PARTNERS = 'create-partners';
    case EDIT_PARTNERS = 'edit-partners';
    case DELETE_PARTNERS = 'delete-partners';

    // Leads
    case VIEW_LEADS = 'view-leads';
    case CREATE_LEADS = 'create-leads';
    case EDIT_LEADS = 'edit-leads';
    case DELETE_LEADS = 'delete-leads';

    // Installments
    case VIEW_INSTALLMENTS = 'view-installments';
    case CREATE_INSTALLMENTS = 'create-installments';
    case EDIT_INSTALLMENTS = 'edit-installments';
    case DELETE_INSTALLMENTS = 'delete-installments';

    // Marketing Campaigns
    case VIEW_MARKETING_CAMPAIGNS = 'view-marketing-campaigns';
    case CREATE_MARKETING_CAMPAIGNS = 'create-marketing-campaigns';
    case EDIT_MARKETING_CAMPAIGNS = 'edit-marketing-campaigns';
    case DELETE_MARKETING_CAMPAIGNS = 'delete-marketing-campaigns';

    // Dashboard
    case VIEW_DASHBOARD = 'view-dashboard';
    case VIEW_ANALYTICS = 'view-analytics';

    // System
    case MANAGE_SETTINGS = 'manage-settings';
    case VIEW_LOGS = 'view-logs';

    // Backups
    case VIEW_BACKUPS = 'view-backups';
    case CREATE_BACKUPS = 'create-backups';
    case DELETE_BACKUPS = 'delete-backups';
    case DOWNLOAD_BACKUPS = 'download-backups';
    case RESTORE_BACKUPS = 'restore-backups';
    case RECOVER_BACKUPS = 'recover-backups';

    // Lead Sources
    case VIEW_LEAD_SOURCES = 'view-lead-sources';
    case CREATE_LEAD_SOURCES = 'create-lead-sources';
    case EDIT_LEAD_SOURCES = 'edit-lead-sources';
    case DELETE_LEAD_SOURCES = 'delete-lead-sources';

    // Student Balance Deposit
    case DEPOSIT_STUDENT_BALANCE = 'deposit-student-balance';

    case TRANSFER_GROUP_MEMBERS = 'transfer_group_members';
    case TRANSFER_WITH_REPRICE = 'transfer_group_members_with_reprice';
    case TRANSFER_OVER_CAPACITY = 'transfer_group_members_over_capacity';

    /**
     * Get permission value
     */
    public function value(): string
    {
        return $this->value;
    }
}
