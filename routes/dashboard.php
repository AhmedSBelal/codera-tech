<?php
use App\Http\Controllers\Dashboard\BranchController;
use App\Http\Controllers\Dashboard\CourseController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\EmailController;
use App\Http\Controllers\Dashboard\EmailTemplateController;
use App\Http\Controllers\Dashboard\ExpenseController;
use App\Http\Controllers\Dashboard\GroupController;
use App\Http\Controllers\Dashboard\GroupMemberController;
use App\Http\Controllers\Dashboard\GroupScheduleController;
use App\Http\Controllers\Dashboard\InstallmentController;
use App\Http\Controllers\Dashboard\InstructorEvaluationController;
use App\Http\Controllers\Dashboard\LeadController;
use App\Http\Controllers\Dashboard\LectureAttendanceController;
use App\Http\Controllers\Dashboard\LectureController;
use App\Http\Controllers\Dashboard\PartnerController;
use App\Http\Controllers\Dashboard\PaymentController;
use App\Http\Controllers\Dashboard\PermissionController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\ReportController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\StudentController;
use App\Http\Controllers\Dashboard\StudentEvaluationController;
use App\Http\Controllers\Dashboard\UserController;
use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Route;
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

        // SUGGESTION: Consider if these self-service routes are needed or if
        // the user routes below can handle this with authorization.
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
        Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::post('users/bulk-delete', [UserController::class, 'bulkDelete'])->name('users.bulk-delete');
        Route::post('users/{user}/resend-verification', [UserController::class, 'resendVerification'])->name('users.resend-verification');

        // Staff Profile Management (Admin)
        Route::get('users/{user}/staff-profile', [UserController::class, 'showStaffProfile'])->name('users.staff-profile.show');
        Route::put('users/{user}/staff-profile', [UserController::class, 'updateStaffProfile'])->name('users.staff-profile.update');

        // Email Management API Routes (specific routes first)
        Route::prefix('emails/api')->name('emails.api.')->group(function () {
            Route::get('users/list', [EmailController::class, 'getUsersList'])->name('users.list');
            Route::get('stats', [EmailController::class, 'getEmailStats'])->name('stats');
            Route::get('recent', [EmailController::class, 'getRecentEmails'])->name('recent');
            Route::post('send', [EmailController::class, 'sendEmail'])->name('send');
            Route::post('{email}/resend', [EmailController::class, 'resendEmail'])->name('resend');
            Route::delete('{id}/cancel', [EmailController::class, 'cancelScheduledEmail'])->name('cancel');
            Route::get('details/{id}', [EmailController::class, 'getEmailDetails'])->name('details');
            Route::get('{email}/attachments/{index}/download', [EmailController::class, 'downloadAttachment'])->name('download-attachment');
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
        Route::post('permissions/{permission}/toggle-status', [PermissionController::class, 'toggleStatus'])->name('permissions.toggle-status');
        Route::post('permissions/bulk-delete', [PermissionController::class, 'bulkDelete'])->name('permissions.bulk-delete');
        Route::resource('permissions', PermissionController::class);

        // Roles Management
        Route::post('roles/{role}/toggle-status', [RoleController::class, 'toggleStatus'])->name('roles.toggle-status');
        Route::post('roles/bulk-delete', [RoleController::class, 'bulkDelete'])->name('roles.bulk-delete');
        Route::resource('roles', RoleController::class);

        // Branch Routes
        Route::resource('branches', BranchController::class);
        Route::post('branches/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])->name('branches.toggle-status');

        // Students Management
        Route::resource('students', StudentController::class);
        Route::post('students/{student}/toggle-status', [StudentController::class, 'toggleStatus'])->name('students.toggle-status');

        // ================================================================
        // COURSES ROUTES
        // ================================================================
        // FIX: Specific routes must come BEFORE the resource route.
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
        Route::prefix('courses/{course}')->name('courses.')->group(function () {
            Route::resource('delivery-modes', CourseDeliveryModeController::class);
            Route::resource('discounts', CourseDiscountController::class);
        });
        // FIX: Removed the duplicate resource route that was here.
        Route::resource('courses', CourseController::class);


        // ================================================================
        // GROUPS ROUTES
        // ================================================================
        // FIX: Specific routes must come BEFORE the resource route.
        // Groups Trashed Routes
        Route::get('groups/trashed', [GroupController::class, 'trashed'])->name('groups.trashed');
        Route::post('groups/{id}/restore', [GroupController::class, 'restore'])->name('groups.restore');
        Route::delete('groups/{id}/force-delete', [GroupController::class, 'forceDelete'])->name('groups.force-delete');
        Route::delete('groups/empty-trash', [GroupController::class, 'emptyTrash'])->name('groups.empty-trash');

        // Groups Additional Routes
        Route::get('groups/{group}/members', [GroupController::class, 'members'])->name('groups.members');
        Route::get('groups/{group}/schedules', [GroupController::class, 'schedules'])->name('groups.schedules');
        Route::post('groups/{group}/enroll', [GroupController::class, 'enrollStudent'])->name('groups.enroll');
        Route::delete('groups/{group}/remove/{student}', [GroupController::class, 'removeStudent'])->name('groups.remove-student');
        Route::post('groups/{group}/toggle-status', [GroupController::class, 'toggleStatus'])->name('groups.toggle-status');
        Route::get('groups/{group}/next-schedule', [GroupController::class, 'getNextSchedule'])->name('groups.next-schedule');

        Route::prefix('groups/{group}')->name('groups.')->group(function () {
            Route::resource('members', GroupMemberController::class);
            Route::resource('discounts', GroupDiscountController::class);
            Route::post('members/{member}/toggle-status', [GroupMemberController::class, 'toggleStatus'])
                ->name('members.toggle-status');
        });

        // SUGGESTION: Moved API route here for better organization.
        Route::get('api/groups/{group}/students', [GroupController::class, 'getGroupStudents'])->name('api.groups.students');

        // Groups Bulk Operations
        Route::post('groups/bulk-restore', [GroupController::class, 'bulkRestore'])->name('groups.bulk-restore');
        Route::delete('groups/bulk-delete', [GroupController::class, 'bulkDelete'])->name('groups.bulk-delete');

        // FIX: Moved the resource route to the END of the group.
        Route::resource('groups', GroupController::class);


        // ================================================================
        // GROUP MEMBERS ROUTES
        // ================================================================
        Route::resource('group-members', GroupMemberController::class);
        // Group Members Additional Routes
        Route::post('group-members/{member}/leave', [GroupMemberController::class, 'leave'])->name('group-members.leave');
        Route::post('group-members/{member}/complete', [GroupMemberController::class, 'complete'])->name('group-members.complete');
        Route::post('group-members/{member}/suspend', [GroupMemberController::class, 'suspend'])->name('group-members.suspend');
        Route::post('group-members/{member}/reactivate', [GroupMemberController::class, 'reactivate'])->name('group-members.reactivate');


        // ================================================================
        // GROUP SCHEDULES ROUTES
        // ================================================================
        Route::resource('group-schedules', GroupScheduleController::class);
        // Group Schedules Additional Routes
        Route::get('group-schedules/{schedule}/next-occurrence', [GroupScheduleController::class, 'getNextOccurrence'])->name('group-schedules.next-occurrence');
        Route::get('group-schedules/{schedule}/previous-occurrence', [GroupScheduleController::class, 'getPreviousOccurrence'])->name('group-schedules.previous-occurrence');
        Route::get('groups/{group}/lectures', [LectureController::class, 'getGroupLectures'])->name('lectures.group-lectures');



        // Lecture Additional Routes
        Route::post('lectures/{lecture}/mark-delivered', [LectureController::class, 'markAsDelivered'])->name('lectures.mark-delivered');
        Route::get('lectures/{id}/evaluate-students', [LectureController::class, 'evaluateStudents'])->name('lectures.evaluate-students');
        Route::post('lectures/{id}/store-student-evaluations', [LectureController::class, 'storeStudentEvaluations'])->name('lectures.store-student-evaluations');
        // ================================================================
        // LECTURES ROUTES
        // ================================================================
        Route::resource('lectures', LectureController::class);

        // ================================================================
        // LECTURE ATTENDANCE ROUTES
        // ================================================================
        Route::prefix('lectures/{lecture:slug}')->name('lectures.')->group(function () {
            Route::get('attendance', [LectureAttendanceController::class, 'index'])
                ->name('attendance.index');
            Route::post('attendance', [LectureAttendanceController::class, 'store'])
                ->name('attendance.store');
            Route::put('attendance/{attendance}', [LectureAttendanceController::class, 'update'])
                ->name('attendance.update');
            Route::delete('attendance/{attendance}', [LectureAttendanceController::class, 'destroy'])
                ->name('attendance.destroy');
            Route::post('attendance/regenerate', [LectureAttendanceController::class, 'regenerate'])
                ->name('attendance.regenerate');
            // Student Evaluations Routes
            Route::prefix('student-evaluations')->name('student-evaluations.')->group(function () {
                Route::get('/', [StudentEvaluationController::class, 'index'])->name('index');
                Route::get('/{evaluation}', [StudentEvaluationController::class, 'show'])->name('show');
                Route::delete('/{evaluation}', [StudentEvaluationController::class, 'destroy'])->name('destroy');
                Route::post('/{evaluation}/regenerate-token', [StudentEvaluationController::class, 'regenerateToken'])->name('regenerate-token');
            });

            // Instructor Evaluations Routes
            Route::prefix('instructor-evaluations')->name('instructor-evaluations.')->group(function () {
                Route::get('/', [InstructorEvaluationController::class, 'index'])->name('index');
                Route::get('/{evaluation}', [InstructorEvaluationController::class, 'show'])->name('show');
                Route::post('/', [InstructorEvaluationController::class, 'store'])->name('store');
                Route::post('/bulk', [InstructorEvaluationController::class, 'bulkStore'])->name('bulk-store');
                Route::put('/{evaluation}', [InstructorEvaluationController::class, 'update'])->name('update');
                Route::delete('/{evaluation}', [InstructorEvaluationController::class, 'destroy'])->name('destroy');
            });
        });
        
        Route::prefix('lectures/{lecture:slug}')->name('lectures.')->group(function () {
            Route::get('attendance', [LectureAttendanceController::class, 'index'])->name('attendance.index');
            Route::post('attendance', [LectureAttendanceController::class, 'store'])->name('attendance.store');
            Route::post('attendance/regenerate', [LectureAttendanceController::class, 'regenerate'])->name('attendance.regenerate');
            Route::delete('attendance/{attendance}', [LectureAttendanceController::class, 'destroy'])->name('attendance.destroy');
            Route::post('mark-delivered', [LectureController::class, 'markAsDelivered'])->name('mark-delivered');
            Route::post('cancel', [LectureController::class, 'cancel'])->name('cancel');
        });

        

        // Partners Management
        Route::resource('partners', PartnerController::class);

        // Leads Management
        Route::resource('leads', LeadController::class);
        Route::post('leads/{lead}/convert', [LeadController::class, 'convertToStudent'])->name('leads.convert');



        // Installments routes
        Route::prefix('installments')->name('installments.')->group(function () {
            Route::get('/', [InstallmentController::class, 'index'])->name('index');
            Route::get('/overdue', [InstallmentController::class, 'overdue'])->name('overdue');
            // Route::get('/overdue', [InstallmentController::class, 'getOverdueInstallments'])->name('overdue');
            Route::post('/mark-overdue', [InstallmentController::class, 'markAsOverdue'])->name('mark-overdue');
            Route::get('/{installment}', [InstallmentController::class, 'show'])->name('show');
            Route::patch('/{installment}/status', [InstallmentController::class, 'updateStatus'])->name('update-status');
            Route::post('/send-reminder', [InstallmentController::class, 'sendReminder'])->name('send-reminder');
        });

        // Payments routes
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/', [PaymentController::class, 'index'])->name('index');
            Route::get('/create', [PaymentController::class, 'create'])->name('create');
            Route::post('/', [PaymentController::class, 'store'])->name('store');
            Route::get('/{payment}', [PaymentController::class, 'show'])->name('show');
            Route::put('/{payment}', [PaymentController::class, 'update'])->name('update');
            Route::delete('/{payment}', [PaymentController::class, 'destroy'])->name('destroy');
        });

        // Expenses routes
        Route::prefix('expenses')->name('expenses.')->group(function () {
            Route::get('/', [ExpenseController::class, 'index'])->name('index');
            Route::post('/', [ExpenseController::class, 'store'])->name('store');
            Route::get('/{expense}', [ExpenseController::class, 'show'])->name('show');
            Route::put('/{expense}', [ExpenseController::class, 'update'])->name('update');
            Route::delete('/{expense}', [ExpenseController::class, 'destroy'])->name('destroy');
        });

        // Reports routes
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
            Route::get('course/{course}', [ReportController::class, 'course'])->name('course');
            Route::get('branch/{branch}', [ReportController::class, 'branch'])->name('branch');
            Route::get('campaign/{campaign}', [ReportController::class, 'campaign'])->name('campaign');
            Route::get('instructor/{instructor}', [ReportController::class, 'instructor'])->name('instructor');

            Route::get('/member-payment-status', [ReportController::class, 'memberPaymentStatus'])->name('member-payment-status');
            Route::get('/instructor-earnings/{group}', [ReportController::class, 'instructorEarnings'])->name('instructor-earnings');
            Route::get('/group-profit/{group}', [ReportController::class, 'groupProfit'])->name('group-profit');
            Route::get('/branch-financials/{branch}', [ReportController::class, 'branchFinancials'])->name('branch-financials');
            Route::get('/monthly-collection', [ReportController::class, 'monthlyCollectionReport'])->name('monthly-collection');
        });

        // ================================================================
        // FINANCIAL SYSTEM
        // ================================================================
        // Invoices Management
        Route::resource('invoices', InvoiceController::class);
        Route::post('invoices/{invoice}/payments', [PaymentController::class, 'store'])
            ->name('invoices.payments.store');
        Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])
            ->name('invoices.print');

        // Instructor Payments Management
        Route::resource('instructor-payments', InstructorPaymentController::class);
        Route::post('instructor-payments/{payment}/approve', [InstructorPaymentController::class, 'approve'])
            ->name('instructor-payments.approve');
        Route::post('instructor-payments/{payment}/pay', [InstructorPaymentController::class, 'pay'])
            ->name('instructor-payments.pay');

        // ================================================================
        // MARKETING CAMPAIGNS
        // ================================================================
        Route::resource('marketing-campaigns', MarketingCampaignController::class);


    });