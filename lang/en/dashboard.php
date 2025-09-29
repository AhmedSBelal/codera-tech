<?php

return [
    'profile' => [
        'controller' => [
            'profile_updated_success' => 'Profile updated successfully',
            'profile_update_failed' => 'Failed to update profile: :error',
            'password_updated_success' => 'Password updated successfully',
            'password_update_failed' => 'Failed to update password: :error',
            'current_password_incorrect' => 'Current password is incorrect',
            'two_factor_setup_initiated' => '2FA setup initiated',
            'two_factor_enable_failed' => 'Failed to enable two-factor authentication: :error',
            'two_factor_confirmed_success' => 'Two-factor authentication confirmed successfully',
            'two_factor_confirm_failed' => 'Failed to confirm two-factor authentication: :error',
            'two_factor_session_expired' => '2FA setup session expired. Please start over.',
            'invalid_auth_code' => 'Invalid authentication code',
            'two_factor_disabled_success' => 'Two-factor authentication disabled successfully',
            'two_factor_disable_failed' => 'Failed to disable two-factor authentication: :error',
            'no_recovery_codes_found' => 'No recovery codes found',
            'recovery_codes_retrieval_failed' => 'Failed to retrieve recovery codes: :error',
            'recovery_codes_regenerated_success' => 'Recovery codes regenerated successfully',
            'recovery_codes_regenerate_failed' => 'Failed to regenerate recovery codes: :error',
            'two_factor_not_enabled' => 'Two-factor authentication is not enabled',
            'logout_other_devices_success' => 'Logged out from :count other devices successfully',
            'logout_other_devices_failed' => 'Failed to logout from other devices: :error',
            'account_deleted_success' => 'Account deleted successfully',
            'account_delete_failed' => 'Failed to delete account: :error',
            'password_incorrect' => 'Password is incorrect',
        ],
        'index' => [
            'page_title' => 'Profile',
            'page_pretitle' => 'Account Settings',
            'profile_information' => 'Profile Information',
            'update_profile' => 'Update Profile',
            'full_name' => 'Full Name',
            'email_address' => 'Email Address',
            'phone_number' => 'Phone Number',
            'language' => 'Language',
            'english' => 'English',
            'arabic' => 'Arabic',
            'member_since' => 'Member Since',
            'security' => 'Security',
            'change_password' => 'Change Password',
            'current_password' => 'Current Password',
            'new_password' => 'New Password',
            'confirm_new_password' => 'Confirm New Password',
            'update_password' => 'Update Password',
            'two_factor_authentication' => 'Two-Factor Authentication',
            'two_factor_enabled' => 'Two-factor authentication is enabled',
            'two_factor_enabled_message' => 'Your account is protected with two-factor authentication.',
            'show_recovery_codes' => 'Show Recovery Codes',
            'regenerate_recovery_codes' => 'Regenerate Recovery Codes',
            'disable_two_factor' => 'Disable Two-Factor Authentication',
            'two_factor_not_enabled' => 'Two-factor authentication is not enabled',
            'two_factor_not_enabled_message' => 'Add an extra layer of security to your account by enabling two-factor authentication.',
            'enable_two_factor' => 'Enable Two-Factor Authentication',
            'recovery_codes' => 'Recovery Codes',
            'recovery_codes_warning' => 'Store these recovery codes in a safe place. They can be used to recover access to your account if your two-factor authentication device is lost.',
            'download_recovery_codes' => 'Download Recovery Codes',
            'copy_recovery_codes' => 'Copy Recovery Codes',
            'active_sessions' => 'Active Sessions',
            'logout_other_devices' => 'Logout Other Devices',
            'this_device' => 'This device',
            'current' => 'Current',
            'active_now' => 'Active now',
            'sessions_info' => 'If necessary, you may logout of all of your other browser sessions across all of your devices. Some of your recent sessions are listed below; however, this list may not be exhaustive.',
            'danger_zone' => 'Danger Zone',
            'delete_account' => 'Delete Account',
            'delete_account_warning' => 'Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.',
            'yes_delete_account' => 'Yes, Delete Account',
            'setup_two_factor' => 'Setup Two-Factor Authentication',
            'step_1_scan_qr' => 'Step 1: Scan QR Code',
            'scan_qr_message' => 'Scan this QR code with your authenticator app:',
            'setup_key_message' => 'Or enter this setup key manually:',
            'copy_setup_key' => 'Copy',
            'step_2_verify' => 'Step 2: Verify Setup',
            'verify_setup_message' => 'Enter the 6-digit code from your authenticator app:',
            'confirm_setup' => 'Confirm Setup',
            'two_factor_success' => 'Two-Factor Authentication Enabled!',
            'success' => 'Success',
            'error' => 'Error',
            'something_went_wrong' => 'Something went wrong. Please try again.',
            'copied' => 'Copied!',
            'setup_key_copied' => 'Setup key copied to clipboard',
            'recovery_codes_copied' => 'Recovery codes copied to clipboard',
            'account_deleted' => 'Account Deleted',
            'are_you_sure' => 'Are you sure?',
            'disable_two_factor_confirm' => 'This will disable two-factor authentication for your account.',
            'yes_disable_it' => 'Yes, disable it',
            'regenerate_codes_confirm' => 'This will invalidate your current recovery codes.',
            'yes_regenerate' => 'Yes, regenerate',
            'logout_other_devices_confirm' => 'This will log you out of all other devices.',
            'yes_logout_other_devices' => 'Yes, logout other devices',
            'cancel' => 'Cancel',
            'close' => 'Close',
            'confirm_password' => 'Enter your password to confirm',
        ],
    ],
    'users' => [
        'index' => [
            // Page Titles & Headers
            'users_management' => 'Users Management',
            'dashboard' => 'Dashboard',
            'users_list' => 'Users List',
            'add_user' => 'Add User',
            'create_user' => 'Create User',
            'edit_user' => 'Edit User',
            'user_details' => 'User Details',
            'user_profile' => 'User Profile',

            // Table Headers
            'user' => 'User',
            'contact' => 'Contact',
            'status' => 'Status',
            'roles' => 'Roles',
            'permissions' => 'Permissions',
            'created' => 'Created',
            'actions' => 'Actions',
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'avatar' => 'Avatar',

            // Status & States
            'active' => 'Active',
            'inactive' => 'Inactive',
            'verified' => 'Verified',
            'unverified' => 'Unverified',
            'all_status' => 'All Status',
            'all_verification' => 'All Verification',
            'all_roles' => 'All Roles',
            'no_roles' => 'No roles',

            // Search & Filters
            'search_users' => 'Search users...',
            'clear_filters' => 'Clear Filters',
            'total_users' => 'Total: :count users',
            'showing' => 'Showing',
            'to' => 'to',
            'of' => 'of',
            'results' => 'results',
            'selected' => 'selected',

            // Actions
            'view' => 'View',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'activate' => 'Activate',
            'deactivate' => 'Deactivate',
            'resend_verification' => 'Resend Verification',
            'delete_selected' => 'Delete Selected',
            'toggle_status' => 'Toggle Status',

            // Messages & Confirmations
            'no_users_found' => 'No users found',
            'no_users_subtitle' => 'Try adjusting your search or filter to find what you\'re looking for.',
            'add_first_user' => 'Add your first user',
            'delete_user_confirm' => 'Delete User?',
            'delete_user_message' => 'This action cannot be undone. Are you sure you want to delete this user?',
            'delete_selected_confirm' => 'Delete Selected Users?',
            'delete_selected_message' => 'This action cannot be undone. Are you sure you want to delete the selected users?',
            'no_users_selected' => 'No Users Selected',
            'select_users_message' => 'Please select users to delete.',
            'yes_delete' => 'Yes, Delete',
            'cancel' => 'Cancel',
            'ok' => 'OK',
            'error' => 'Error',
            'something_went_wrong' => 'Something went wrong',

            // Form Labels & Placeholders
            'user_information' => 'User Information',
            'personal_details' => 'Personal Details',
            'account_settings' => 'Account Settings',
            'role_permissions' => 'Roles & Permissions',
            'full_name' => 'Full Name',
            'email_address' => 'Email Address',
            'phone_number' => 'Phone Number',
            'profile_avatar' => 'Profile Avatar',
            'password' => 'Password',
            'confirm_password' => 'Confirm Password',
            'account_status' => 'Account Status',
            'email_verification' => 'Email Verification',
            'assign_roles' => 'Assign Roles',
            'direct_permissions' => 'Direct Permissions',

            // Success Messages
            'user_created' => 'User Created Successfully!',
            'user_updated' => 'User Updated Successfully!',
            'user_deleted' => 'User Deleted!',
            'status_updated' => 'Status Updated!',
            'verification_sent' => 'Verification Email Sent!',
            'users_deleted' => 'Users Deleted Successfully!',

            // Error Messages
            'creation_failed' => 'Creation Failed!',
            'update_failed' => 'Update Failed!',
            'deletion_failed' => 'Deletion Failed!',
            'status_update_failed' => 'Status Update Failed!',
            'email_send_failed' => 'Email Send Failed!',
            'action_not_allowed' => 'Action Not Allowed!',
            'cannot_delete_self' => 'You cannot delete your own account.',
            'cannot_deactivate_self' => 'You cannot deactivate your own account.',
            'protected_user_error' => 'Cannot Delete Protected User',
            'validation_error' => 'Validation Error',
            'unexpected_error' => 'An unexpected error occurred. Please try again or contact support if the problem persists.',

            // Helper Text
            'created_by' => 'by :name',
            'updated_by' => 'by :name',
            'default_password_notice' => 'Default password: \'password\'. Verification email sent to :email.',
            'avatar_updated' => '(avatar updated)',
            'avatar_removed' => '(avatar removed)',
            'password_updated' => '(password updated)',
            'roles_assigned' => 'with :count role(s)',
            'permissions_assigned' => 'with :count permission(s)',
            'roles_and_permissions' => 'with :roles role(s) and :permissions permission(s)',

            // Pagination
            'previous' => 'Previous',
            'next' => 'Next',
            'page' => 'Page',

            // Bulk Operations
            'bulk_actions' => 'Bulk Actions',
            'bulk_delete' => 'Bulk Delete',
            'bulk_activate' => 'Bulk Activate',
            'bulk_deactivate' => 'Bulk Deactivate',

            // Additional States
            'online' => 'Online',
            'offline' => 'Offline',
            'last_seen' => 'Last seen :time',
            'never_logged_in' => 'Never logged in',
            'email_verified_at' => 'Email verified at :date',
            'created_at' => 'Created at :date',
            'updated_at' => 'Updated at :date',

            'pagination' => 'Pagination Navigation',
            'first_page' => 'First page',
            'previous_page' => 'Previous page',
            'next_page' => 'Next page',
            'last_page' => 'Last page',
            'go_to' => 'Go to',
            'show' => 'Show',
            'per_page' => 'per page',
            'page' => 'Page',
            'invalid_page_number' => 'Invalid page number',
            'enter_page_number' => 'Please enter a number between 1 and',
        ],
        'create' => [
            // Page titles
            'page_title' => 'Create User',
            'page_pretitle' => 'Users Management',

            // Actions
            'back_to_users' => 'Back to Users',
            'cancel' => 'Cancel',
            'create_user' => 'Create User',

            // Section titles
            'basic_information' => 'Basic Information',
            'account_security' => 'Account Security',
            'user_roles' => 'User Roles',
            'direct_permissions' => 'Direct Permissions',

            // Form labels
            'full_name' => 'Full Name',
            'email_address' => 'Email Address',
            'phone_number' => 'Phone Number',
            'profile_avatar' => 'Profile Avatar',
            'account_active' => 'Account Active',
            'language' => 'Language',
            'custom_password' => 'Custom Password',
            'confirm_password' => 'Confirm Password',

            // Placeholders
            'enter_full_name' => 'Enter full name',
            'enter_email_address' => 'Enter email address',
            'enter_phone_number' => 'Enter phone number',
            'select_language' => 'Select Language',
            'leave_empty_default_password' => 'Leave empty to use default password',
            'confirm_the_password' => 'Confirm the password',

            // Help text
            'avatar_help_text' => 'Upload an avatar image (JPEG, PNG, JPG, GIF - Max: 2MB)',
            'account_active_help' => 'Enable this to activate the user account immediately',
            'additional_permissions_help' => 'Additional permissions not covered by roles',

            // Password section
            'default_password_policy_title' => 'Default Password Policy',
            'default_password_policy_message' => 'New users will be created with the default password "password" and must verify their email before accessing the system. They should change their password on first login.',

            // Empty states
            'no_roles_available' => 'No Roles Available',
            'no_roles_message' => 'No roles have been defined yet.',
            'no_permissions_available' => 'No Permissions Available',
            'no_permissions_message' => 'No permissions have been defined yet.',
            'no_description' => 'No description',

            // Password strength
            'very_weak' => 'Very Weak',
            'weak' => 'Weak',
            'fair' => 'Fair',
            'good' => 'Good',
            'strong' => 'Strong',

            // Language options
            'english' => 'English',
            'arabic' => 'Arabic',
        ],
        'edit' => [
            // Page titles
            'page_title' => 'Edit User',
            'page_pretitle' => 'Users Management',

            // Actions
            'view_user' => 'View User',
            'back_to_users' => 'Back to Users',
            'cancel' => 'Cancel',
            'update_user' => 'Update User',
            'upload_new_avatar' => 'Upload New Avatar',
            'remove_avatar' => 'Remove Avatar',
            'resend_verification_email' => 'Resend Verification Email',

            // Status badges
            'active' => 'Active',
            'inactive' => 'Inactive',
            'verified' => 'Verified',
            'unverified' => 'Unverified',
            'pending' => 'Pending',

            // Section titles
            'basic_information' => 'Basic Information',
            'change_password' => 'Change Password',
            'account_information' => 'Account Information',
            'user_roles' => 'User Roles',
            'direct_permissions' => 'Direct Permissions',
            'self_edit_warning' => 'Self-Edit Warning',

            // Form labels
            'full_name' => 'Full Name',
            'email_address' => 'Email Address',
            'phone_number' => 'Phone Number',
            'profile_avatar' => 'Profile Avatar',
            'account_active' => 'Account Active',
            'new_password' => 'New Password',
            'confirm_new_password' => 'Confirm New Password',

            // Placeholders
            'enter_full_name' => 'Enter full name',
            'enter_email_address' => 'Enter email address',
            'enter_phone_number' => 'Enter phone number',
            'enter_new_password' => 'Enter new password (optional)',
            'confirm_the_new_password' => 'Confirm the new password',

            // Help text
            'avatar_help_text' => 'Upload an avatar image (JPEG, PNG, JPG, GIF - Max: 2MB)',
            'account_active_help' => 'Enable this to activate the user account',
            'additional_permissions_help' => 'Additional permissions not covered by roles',

            // Password section
            'password_update_title' => 'Password Update',
            'password_update_message' => 'Leave password fields empty to keep the current password unchanged. If you enter a new password, the user will need to use it on their next login.',

            // Password strength
            'very_weak' => 'Very Weak',
            'weak' => 'Weak',
            'fair' => 'Fair',
            'good' => 'Good',
            'strong' => 'Strong',

            // Account info
            'created' => 'Created',
            'last_updated' => 'Last Updated',
            'email_verified' => 'Email Verified',
            'email_verification' => 'Email Verification',
            'not_verified_yet' => 'Not verified yet',

            // Self-edit warning
            'self_edit_title' => 'You are editing your own account',
            'self_edit_message' => 'Be careful when modifying your own roles and permissions. Removing admin roles or deactivating your account may prevent you from managing the system.',

            // Empty states
            'no_roles_available' => 'No Roles Available',
            'no_roles_message' => 'No roles have been defined yet.',
            'no_permissions_available' => 'No Permissions Available',
            'no_permissions_message' => 'No permissions have been defined yet.',
            'no_description' => 'No description',

            // Undo button
            'undo_remove' => 'Undo Remove',
        ],
        'show' => [
            // Page metadata
            'page_title' => 'User Profile: :name',
            'page_pretitle' => 'User Details',

            // Page actions
            'edit_button' => 'Edit User',
            'back_button' => 'Back to Users',

            // Status badges
            'status_active' => 'Active',
            'status_inactive' => 'Inactive',
            'verified' => 'Verified',
            'unverified' => 'Unverified',

            // Profile card
            'no_address' => 'No address provided',
            'joined' => 'Joined',
            'last_update' => 'Last Update',

            // Quick actions
            'quick_actions' => 'Quick Actions',
            'resend_verification' => 'Resend Verification Email',
            'deactivate_account' => 'Deactivate Account',
            'activate_account' => 'Activate Account',

            // Basic information
            'basic_info_title' => 'Basic Information',
            'full_name' => 'Full Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'address' => 'Address',

            // Roles and permissions
            'roles_permissions_title' => 'Roles & Permissions',
            'roles' => 'Roles',
            'no_roles' => 'No roles assigned',
            'direct_permissions' => 'Direct Permissions',
            'no_permissions' => 'No direct permissions assigned',

            // Audit information
            'audit_title' => 'Audit Information',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'verified_at' => 'Verified At',
        ],
        'userRequest' => [
            // Validation messages
            'name_required' => 'The name field is required.',
            'name_min' => 'The name must be at least 2 characters.',
            'name_max' => 'The name must not exceed 255 characters.',

            'email_required' => 'The email field is required.',
            'email_email' => 'Please enter a valid email address.',
            'email_unique' => 'This email address is already registered.',
            'email_max' => 'The email must not exceed 255 characters.',

            'phone_max' => 'The phone number must not exceed 20 characters.',

            'language_required' => 'Please select a language.',
            'language_in' => 'The selected language is invalid.',

            'password_required' => 'The password field is required.',
            'password_min' => 'The password must be at least 8 characters.',
            'password_confirmed' => 'The password confirmation does not match.',

            'avatar_image' => 'The avatar must be an image file.',
            'avatar_mimes' => 'The avatar must be a file of type: jpeg, png, jpg, gif.',
            'avatar_max' => 'The avatar file size must not exceed 2MB.',

            'roles_array' => 'The roles field must be an array.',
            'roles_each_string' => 'Each role must be a string.',
            'roles_each_exists' => 'One or more selected roles do not exist.',

            'permissions_array' => 'The permissions field must be an array.',
            'permissions_each_string' => 'Each permission must be a string.',
            'permissions_each_exists' => 'One or more selected permissions do not exist.',

            'roles_self_demotion' => 'You cannot remove admin roles from your own account.',

            // Custom attributes
            'attribute_name' => 'full name',
            'attribute_email' => 'email address',
            'attribute_phone' => 'phone number',
            'attribute_is_active' => 'account status',
            'attribute_password' => 'password',
            'attribute_roles_each' => 'role',
            'attribute_permissions_each' => 'permission',
        ],
        'userController' => [
            // Store method success message
            'store_success_title' => 'User Created Successfully!',
            'store_success_text' => "User ':name' has been created:assignmentText. Default password: 'password'. Verification email sent to :email.",

            // Store method error message
            'store_error_title' => 'Creation Failed!',
            'store_error_text' => 'An error occurred while creating the user. Please check the logs and try again.',

            // Update method success message
            'update_success_title' => 'User Updated Successfully!',
            'update_success_text' => "User ':name' has been updated:assignmentText:avatarText.",

            // Update method error message
            'update_error_title' => 'Update Failed!',
            'update_error_text' => 'An error occurred while updating the user. Please try again.',

            // Destroy method self-deletion error
            'destroy_self_error_title' => 'Action Not Allowed!',
            'destroy_self_error_text' => 'You cannot delete your own account.',
            'destroy_self_confirm_button' => 'I Understand',

            // Destroy method protected user error
            'destroy_protected_error_title' => 'Cannot Delete Protected User',
            'destroy_protected_error_text' => "User ':name' has protected role(s) (:roles) and cannot be deleted.",
            'destroy_protected_confirm_button' => 'I Understand',

            // Destroy method success message
            'destroy_success_title' => 'User Deleted!',
            'destroy_success_text' => "User ':name' has been permanently deleted.",
            'destroy_success_confirm_button' => 'OK',

            // Destroy method error message
            'destroy_error_title' => 'Deletion Failed!',
            'destroy_error_text' => 'An unexpected error occurred while deleting the user. Please try again or contact support if the problem persists.',
            'destroy_error_footer' => 'Contact administrator if this problem persists.',
            'destroy_error_footer_debug' => 'Error: :error',
            'destroy_error_confirm_button' => 'Try Again',

            // Toggle status self-deactivation error
            'toggle_status_self_error_title' => 'Action Not Allowed!',
            'toggle_status_self_error_text' => 'You cannot deactivate your own account.',

            // Toggle status success
            'toggle_status_success_message' => "User ':name' has been :status successfully.",
            'toggle_status_success_title_activated' => 'Activated!',
            'toggle_status_success_title_deactivated' => 'Deactivated!',
            'toggle_status_success_text_activated' => "User ':name' is now activated.",
            'toggle_status_success_text_deactivated' => "User ':name' is now deactivated.",

            // Toggle status error
            'toggle_status_error_title' => 'Status Update Failed!',
            'toggle_status_error_text' => 'Please try again or contact administrator.',

            // Bulk delete validation messages
            'bulk_delete_validation_required' => 'No users selected for deletion.',
            'bulk_delete_validation_array' => 'Invalid user selection format.',
            'bulk_delete_validation_min' => 'At least one user must be selected.',
            'bulk_delete_validation_exists' => 'One or more selected users do not exist.',
            'bulk_delete_validation_integer' => 'Invalid user ID format.',

            // Bulk delete self-exclusion warning
            'bulk_delete_self_warning_title' => 'Security Notice',
            'bulk_delete_self_warning_text' => 'Your own account was excluded from bulk deletion for security reasons.',

            // Bulk delete no valid users
            'bulk_delete_no_valid_title' => 'No Valid Users Selected',
            'bulk_delete_no_valid_text' => 'Please select valid users to delete (excluding yourself).',

            // Bulk delete protected users error
            'bulk_delete_protected_error_title' => 'Cannot Delete Protected Users',
            'bulk_delete_protected_error_text' => 'The following users have protected roles and cannot be deleted: :names',

            // Bulk delete success
            'bulk_delete_success_title' => 'Bulk Deletion Completed!',
            'bulk_delete_success_text' => ':count user(s) deleted successfully: :names',

            // Bulk delete validation error
            'bulk_delete_validation_error_title' => 'Validation Error',

            // Bulk delete error
            'bulk_delete_error_title' => 'Bulk Deletion Failed!',
            'bulk_delete_error_text' => 'An unexpected error occurred during bulk deletion. Please try again or contact support if the problem persists.',
            'bulk_delete_error_footer' => '',
            'bulk_delete_error_footer_debug' => 'Error: :error',

            // Bulk delete AJAX error
            'bulk_delete_ajax_error_message' => 'An error occurred during bulk deletion.',
            'bulk_delete_ajax_no_valid_message' => 'No valid users selected for deletion.',
            'bulk_delete_ajax_error_debug' => 'Internal server error',

            // Resend verification already verified
            'resend_verification_already_verified_title' => 'Already Verified',
            'resend_verification_already_verified_text' => "This user's email is already verified.",

            // Resend verification success
            'resend_verification_success_title' => 'Verification Email Sent!',
            'resend_verification_success_text' => 'Verification email sent to :email',

            // Resend verification error
            'resend_verification_error_title' => 'Email Send Failed!',
            'resend_verification_error_text' => 'Could not send verification email. Please try again.',
        ]
    ],
];
