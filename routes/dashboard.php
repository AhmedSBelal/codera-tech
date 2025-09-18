<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\DashboardController;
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

    // Route::resource('users', UserController::class)
    //     ->middleware([
    //         'index' => 'permission:view users',
    //         'show' => 'permission:view users',
    //         'create' => 'permission:create users',
    //         'store' => 'permission:create users',
    //         'edit' => 'permission:edit users',
    //         'update' => 'permission:edit users',
    //         'destroy' => 'permission:delete users'
    //     ]);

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

    // Bulk operations routes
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

});