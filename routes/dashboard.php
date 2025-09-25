<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Dashboard\UserController;
// use App\Http\Controllers\Dashboard\EmailController;
// use App\Http\Controllers\Dashboard\ProfileController;
// use App\Http\Controllers\Dashboard\DashboardController;
// use App\Http\Controllers\Dashboard\EmailTemplateController;
// use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


// /*
// |--------------------------------------------------------------------------
// | Dashboard Routes
// |--------------------------------------------------------------------------
// |
// | Here is where you can register dashboard routes for your application.
// | These routes are loaded by the RouteServiceProvider within a group which
// | contains the "web" middleware group and dashboard prefix.
// |
// */

// Route::prefix('dashboard')->name('dashboard.')->middleware(['auth', 'verified'])->group(function () {
//     Route::get('/', [DashboardController::class, 'index'])->name('index');

//     Route::resource('users', UserController::class)
//     ->middleware([
//         'index' => 'role_or_permission:view users',
//         'show' => 'role_or_permission:view users',
//         'create' => 'role_or_permission:create users',
//         'store' => 'role_or_permission:create users',
//         'edit' => 'role_or_permission:edit users',
//         'update' => 'role_or_permission:edit users',
//         'destroy' => 'role_or_permission:delete users'
//     ]);
        
//     Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

//     // Bulk operations routes
//     Route::post('users/bulk-delete', [UserController::class, 'bulkDelete'])
//         ->name('users.bulk-delete')
//         ->middleware('can:delete users');

//     Route::post('users/{user}/resend-verification', [UserController::class, 'resendVerification'])
//         ->name('users.resend-verification')
//         ->middleware('can:edit users');


//     // Profile routes
//     Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
//     Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
//     Route::delete('/profile', [ProfileController::class, 'deleteAccount'])->name('profile.delete');
//     Route::post('/profile/logout-other-devices', [ProfileController::class, 'logoutOtherDevices'])->name('profile.logout-other-devices');

//     // Two-Factor Authentication routes
//     Route::post('/profile/two-factor/enable', [ProfileController::class, 'enableTwoFactor'])->name('two-factor.enable');
//     Route::post('/profile/two-factor/confirm', [ProfileController::class, 'confirmTwoFactor'])->name('two-factor.confirm');
//     Route::delete('/profile/two-factor/disable', [ProfileController::class, 'disableTwoFactor'])->name('two-factor.disable');
//     Route::get('/profile/two-factor/recovery-codes', [ProfileController::class, 'getRecoveryCodes'])->name('two-factor.recovery-codes');
//     Route::post('/profile/two-factor/recovery-codes', [ProfileController::class, 'regenerateRecoveryCodes'])->name('two-factor.recovery-codes.regenerate');


//     // Email functionality routes
//     Route::prefix('emails')->name('emails.')->group(function () {
//         // Send email
//         Route::post('/send', [EmailController::class, 'sendEmail'])->name('send');
        
//         // Get email statistics
//         Route::get('/stats', [EmailController::class, 'getEmailStats'])->name('stats');
        
//         // Get recent emails
//         Route::get('/recent', [EmailController::class, 'getRecentEmails'])->name('recent');
        
//         // Cancel scheduled email
//         Route::delete('/{id}/cancel', [EmailController::class, 'cancelScheduledEmail'])->name('cancel');
        
//         // Get email details
//         Route::get('details/{id}', [EmailController::class, 'getEmailDetails'])->name('details');

//         // Users list for email recipients
//         Route::get('/users/list', [EmailController::class, 'getUsersList'])->name('users.list');

//     });
    
    

//     // Email CRUD routes (add to existing dashboard routes)
//     Route::resource('emails', EmailController::class)->only(['index', 'show', 'edit', 'update', 'create']);
//     Route::post('emails/{email}/resend', [EmailController::class, 'resendEmail'])->name('emails.resend');
//     Route::delete('emails/{email}', [EmailController::class, 'destroy'])->name('emails.destroy');

//     // Email Templates routes
//     Route::resource('email-templates', EmailTemplateController::class);
//     Route::post('email-templates/{template}/duplicate', [EmailTemplateController::class, 'duplicate'])->name('email-templates.duplicate');

// });




use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\EmailController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\EmailTemplateController;
use App\Models\EmailTemplate;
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

Route::prefix('dashboard')->name('dashboard.')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // Users routes
    Route::resource('users', UserController::class)
    ->middleware([
        'index' => 'role_or_permission:view users',
        'show' => 'role_or_permission:view users',
        'create' => 'role_or_permission:create users',
        'store' => 'role_or_permission:create users',
        'edit' => 'role_or_permission:edit users',
        'update' => 'role_or_permission:edit users',
        'destroy' => 'role_or_permission:delete users'
    ]);
        
    Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('users/bulk-delete', [UserController::class, 'bulkDelete'])
        ->name('users.bulk-delete')
        ->middleware('can:delete users');
    Route::post('users/{user}/resend-verification', [UserController::class, 'resendVerification'])
        ->name('users.resend-verification')
        ->middleware('can:edit users');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [ProfileController::class, 'deleteAccount'])->name('profile.delete');
    Route::post('/profile/logout-other-devices', [ProfileController::class, 'logoutOtherDevices'])->name('profile.logout-other-devices');

    // Two-Factor Authentication routes
    Route::post('/profile/two-factor/enable', [ProfileController::class, 'enableTwoFactor'])->name('two-factor.enable');
    Route::post('/profile/two-factor/confirm', [ProfileController::class, 'confirmTwoFactor'])->name('two-factor.confirm');
    Route::delete('/profile/two-factor/disable', [ProfileController::class, 'disableTwoFactor'])->name('two-factor.disable');
    Route::get('/profile/two-factor/recovery-codes', [ProfileController::class, 'getRecoveryCodes'])->name('two-factor.recovery-codes');
    Route::post('/profile/two-factor/recovery-codes', [ProfileController::class, 'regenerateRecoveryCodes'])->name('two-factor.recovery-codes.regenerate');

    // Email Routes - FIXED ORDER
    // API routes first (specific routes before resource routes)
    Route::prefix('emails')->name('emails.')->group(function () {
        // Users list for email recipients
        Route::get('users/list', [EmailController::class, 'getUsersList'])->name('users.list');
        
        // Email statistics and data
        Route::get('stats', [EmailController::class, 'getEmailStats'])->name('stats');
        Route::get('recent', [EmailController::class, 'getRecentEmails'])->name('recent');
        
        // Email actions
        Route::post('send', [EmailController::class, 'sendEmail'])->name('send');
        Route::post('{email}/resend', [EmailController::class, 'resendEmail'])->name('resend');
        Route::delete('{id}/cancel', [EmailController::class, 'cancelScheduledEmail'])->name('cancel');
        Route::get('details/{id}', [EmailController::class, 'getEmailDetails'])->name('details');
        
        // File downloads
        Route::get('{email}/attachments/{index}/download', [EmailController::class, 'downloadAttachment'])
            ->name('download-attachment');
        Route::get('{email}/export', [EmailController::class, 'exportReport'])->name('export');
    });
    
    // Email CRUD routes (after API routes)
    Route::resource('emails', EmailController::class)->only(['index', 'show', 'create', 'edit', 'update']);
    Route::delete('emails/{email}', [EmailController::class, 'destroy'])->name('emails.destroy');



      // Email Templates API routes - specific routes first
      Route::prefix('email-templates/api')->name('email-templates.api.')->group(function () {
        // Route::post('send-test', [EmailTemplateController::class, 'sendTestEmail'])->name('send-test');
        Route::get('dropdown', [EmailTemplateController::class, 'getTemplatesForDropdown'])->name('dropdown');
        // Route::post('duplicate/{template}', [EmailTemplateController::class, 'duplicate'])->name('duplicate');
    });

    // Email Templates routes
    Route::resource('email-templates', EmailTemplateController::class);
    Route::post('email-templates/{template}/duplicate', [EmailTemplateController::class, 'duplicate'])
        ->name('email-templates.duplicate');
    Route::post('email-templates/send-test', [EmailTemplateController::class, 'sendTestEmail'])
        ->name('email-templates.send-test');
    // Route::get('email-templates/dropdown', [EmailTemplateController::class, 'getTemplatesForDropdown'])
    //     ->name('email-templates.dropdown');
});

