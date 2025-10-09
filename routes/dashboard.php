<?php

use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\EmailController;
use App\Http\Controllers\Dashboard\BranchController;
use App\Http\Controllers\Dashboard\CourseController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\StudentController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\PermissionController;
use App\Http\Controllers\Dashboard\EmailTemplateController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
|
| Here is where you can register dashboard routes for your application.
| These routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group and dashboard prefix.
|
*/

// Profile Management
Route::prefix('dashboard/profile')->name('dashboard.profile.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
        Route::delete('/', [ProfileController::class, 'deleteAccount'])->name('delete');
        Route::post('/logout-other-devices', [ProfileController::class, 'logoutOtherDevices'])->name('logout-other-devices');


        // Staff Profile Management (User Self-Service)
        Route::get('/staff-profile', [ProfileController::class, 'showStaffProfile'])->name('staff-profile.show');
        Route::put('/staff-profile', [ProfileController::class, 'updateStaffProfile'])->name('staff-profile.update');


        // Two-Factor Authentication
        Route::prefix('two-factor')->name('two-factor.')->group(function () {
            Route::post('/enable', [ProfileController::class, 'enableTwoFactor'])->name('enable');
            Route::post('/confirm', [ProfileController::class, 'confirmTwoFactor'])->name('confirm');
            Route::delete('/disable', [ProfileController::class, 'disableTwoFactor'])->name('disable');
            Route::get('/recovery-codes', [ProfileController::class, 'getRecoveryCodes'])->name('recovery-codes');
            Route::post('/recovery-codes', [ProfileController::class, 'regenerateRecoveryCodes'])->name('recovery-codes.regenerate');
        });
    });

Route::prefix('dashboard')
    ->name('dashboard.')
    ->middleware(['auth', 'verified'])
    ->group(function () {

        // Dashboard home
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        // Users Management
        Route::resource('users', UserController::class);
        Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
        Route::post('users/bulk-delete', [UserController::class, 'bulkDelete'])
            ->name('users.bulk-delete');
        Route::post('users/{user}/resend-verification', [UserController::class, 'resendVerification'])
            ->name('users.resend-verification');

            // Staff Profile Management (Admin)
        Route::get('users/{user}/staff-profile', [UserController::class, 'showStaffProfile'])
            ->name('users.staff-profile.show');
        Route::put('users/{user}/staff-profile', [UserController::class, 'updateStaffProfile'])
            ->name('users.staff-profile.update');


        // Email Management API Routes (specific routes first)
        Route::prefix('emails/api')->name('emails.api.')->group(function () {
            Route::get('users/list', [EmailController::class, 'getUsersList'])->name('users.list');
            Route::get('stats', [EmailController::class, 'getEmailStats'])->name('stats');
            Route::get('recent', [EmailController::class, 'getRecentEmails'])->name('recent');
            Route::post('send', [EmailController::class, 'sendEmail'])->name('send');
            Route::post('{email}/resend', [EmailController::class, 'resendEmail'])->name('resend');
            Route::delete('{id}/cancel', [EmailController::class, 'cancelScheduledEmail'])->name('cancel');
            Route::get('details/{id}', [EmailController::class, 'getEmailDetails'])->name('details');
            Route::get('{email}/attachments/{index}/download', [EmailController::class, 'downloadAttachment'])
                ->name('download-attachment');
            Route::get('{email}/export', [EmailController::class, 'exportReport'])->name('export');
        });

        // Email CRUD Routes
        Route::resource('emails', EmailController::class);

        // Email Templates API Routes (specific routes first)
        Route::prefix('email-templates/api')->name('email-templates.api.')->group(function () {
            Route::post('send-test', [EmailTemplateController::class, 'sendTestEmail'])->name('send-test');
            Route::get('dropdown', [EmailTemplateController::class, 'getTemplatesForDropdown'])->name('dropdown');
            Route::post('duplicate/{template}', [EmailTemplateController::class, 'duplicate'])->name('duplicate');
        });

        // Email Templates CRUD Routes
        Route::resource('email-templates', EmailTemplateController::class);

        // Permissions Management
        Route::post('permissions/{permission}/toggle-status', [PermissionController::class, 'toggleStatus'])
            ->name('permissions.toggle-status');
        Route::post('permissions/bulk-delete', [PermissionController::class, 'bulkDelete'])
            ->name('permissions.bulk-delete');
        Route::resource('permissions', PermissionController::class);

        // Roles Management
        Route::post('roles/{role}/toggle-status', [RoleController::class, 'toggleStatus'])
            ->name('roles.toggle-status');
        Route::post('roles/bulk-delete', [RoleController::class, 'bulkDelete'])
            ->name('roles.bulk-delete');
        Route::resource('roles', RoleController::class);

        // Branch Routes
        Route::resource('branches', BranchController::class);
        Route::post('branches/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])
            ->name('branches.toggle-status');

        // Students Management
        Route::resource('students', StudentController::class);
        Route::post('students/{student}/toggle-status', [StudentController::class, 'toggleStatus'])
        ->name('students.toggle-status');

        // Courses Management
       
        // Additional management routes
        Route::get('courses/trashed', [CourseController::class, 'trashed'])->name('courses.trashed');
        Route::post('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');
        Route::delete('courses/{id}/force-delete', [CourseController::class, 'forceDelete'])->name('courses.force-delete');
        Route::post('courses/{id}/toggle-status', [CourseController::class, 'toggleStatus'])->name('courses.toggle-status');
        // Utility routes
        Route::post('courses/generate-slug', [CourseController::class, 'generateSlug'])->name('courses.generate-slug');
        // Add these routes to your dashboard courses section
        Route::post('courses/bulk-restore', [CourseController::class, 'bulkRestore'])->name('courses.bulk-restore');
        Route::delete('courses/bulk-delete', [CourseController::class, 'bulkDelete'])->name('courses.bulk-delete');
        Route::resource('courses', CourseController::class);
        

    });
