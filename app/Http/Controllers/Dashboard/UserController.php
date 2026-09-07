<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\Permission as PermissionEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Users\UserRequest;
use App\Models\Branch;
use App\Models\Permission;
use App\Models\Role;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use SweetAlert2\Laravel\Swal;

class UserController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:'.PermissionEnum::VIEW_USERS->value, only: ['index']),
            new Middleware('can:'.PermissionEnum::VIEW_USER_DETAILS->value, only: ['show', 'showStaffProfile']),
            new Middleware('can:'.PermissionEnum::CREATE_USERS->value, only: ['create', 'store']),
            new Middleware('can:'.PermissionEnum::EDIT_USERS->value, only: ['edit', 'update', 'toggleStatus']),
            new Middleware('can:'.PermissionEnum::DELETE_USERS->value, only: ['destroy', 'bulkDelete', 'bulkDeleteAjax']),
            new Middleware('can:'.PermissionEnum::RESEND_USER_VERIFICATION->value, only: ['resendVerification']),
            new Middleware('can:'.PermissionEnum::MANAGE_STAFF_PROFILES->value, only: ['updateStaffProfile']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

        $currentLocale = app()->getLocale();
        $languagesToFetch = array_unique([$currentLocale, 'ar']);

        $query = User::with([
            'creator',
            'roles',
            'branches',
            'staffProfile.translations' => function ($q) use ($languagesToFetch) {
                $q->whereIn('language', $languagesToFetch);
            }]);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status') && $request->status !== '') {
            $status = $request->status == '1' ? true : false;
            $query->where('is_active', $status);
        }

        // Filter by verification
        if ($request->filled('verified') && $request->verified !== '') {
            if ($request->verified == '1') {
                $query->whereNotNull('email_verified_at');
            } else {
                $query->whereNull('email_verified_at');
            }
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        $query->orderBy('created_at', 'desc');
        $users = $query->paginate($perPage)->withQueryString();
        $roles = Role::all();

        return view('dashboard.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        $permissions = Permission::all();
        $branches = Branch::where('is_active', true)->get(); // Only active branches

        return view('dashboard.users.create', compact('roles', 'permissions', 'branches'));
    }

    public function store(UserRequest $request)
    {
        try {
            $data = $request->validated();

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                $data['avatar'] = 'avatars/'.$this->uploadAvatar($request->file('avatar'));
            }

            // Always use default password for new users
            $data['password'] = Hash::make('password');

            // Set account status
            $data['is_active'] = $request->boolean('is_active', false);
            $data['email_verified_at'] = null;
            $data['created_by'] = auth()->id();

            // Remove roles, permissions, and branches from user data
            unset($data['roles'], $data['permissions'], $data['branches']);

            $user = User::create($data);

            $rolesAssigned = 0;
            $permissionsAssigned = 0;
            $branchesAssigned = 0;

            // Assign roles if provided
            if ($request->filled('roles') && is_array($request->roles)) {
                $validRoles = Role::whereIn('name', $request->roles)->pluck('name')->toArray();
                if (! empty($validRoles)) {
                    $user->assignRole($validRoles);
                    $rolesAssigned = count($validRoles);

                    Log::info('Roles assigned to user', [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'roles' => $validRoles,
                        'assigned_by' => auth()->id(),
                    ]);
                }
            }

            // Assign direct permissions if provided
            if ($request->filled('permissions') && is_array($request->permissions)) {
                $validPermissions = Permission::whereIn('name', $request->permissions)->pluck('name')->toArray();
                if (! empty($validPermissions)) {
                    $user->givePermissionTo($validPermissions);
                    $permissionsAssigned = count($validPermissions);

                    Log::info('Direct permissions assigned to user', [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'permissions' => $validPermissions,
                        'assigned_by' => auth()->id(),
                    ]);
                }
            }

            // Assign branches if provided
            if ($request->filled('branches') && is_array($request->branches)) {
                $validBranches = Branch::whereIn('id', $request->branches)->pluck('id')->toArray();
                if (! empty($validBranches)) {
                    $user->branches()->sync($validBranches);
                    $branchesAssigned = count($validBranches);

                    Log::info('Branches assigned to user', [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'branch_ids' => $validBranches,
                        'assigned_by' => auth()->id(),
                    ]);
                }
            }

            // Send email verification
            event(new Registered($user));

            // Prepare detailed success message
            $assignmentDetails = [];
            if ($rolesAssigned > 0) {
                $assignmentDetails[] = "{$rolesAssigned} role(s)";
            }
            if ($permissionsAssigned > 0) {
                $assignmentDetails[] = "{$permissionsAssigned} direct permission(s)";
            }
            if ($branchesAssigned > 0) {
                $assignmentDetails[] = "{$branchesAssigned} branch(es)";
            }

            $assignmentText = ! empty($assignmentDetails)
                ? ' with '.implode(', ', $assignmentDetails)
                : '';

            Swal::success([
                'title' => __('dashboard.users.userController.store_success_title'),
                'text' => __(
                    'dashboard.users.userController.store_success_text',
                    ['name' => $user->name, 'assignmentText' => $assignmentText, 'email' => $user->email]
                ),
                'icon' => 'success',
                'timer' => 6000,
                'timerProgressBar' => true,
            ]);

            return redirect()->route('dashboard.users.index');
        } catch (\Exception $e) {
            Log::error('User creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['password', 'password_confirmation']),
                'created_by' => auth()->id(),
            ]);

            Swal::error([
                'title' => __('dashboard.users.userController.store_error_title'),
                'text' => __('dashboard.users.userController.store_error_text'),
                'icon' => 'error',
                'timer' => 5000,
                'timerProgressBar' => true,
            ]);

            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {

        $user->load([
            'creator',
            'updater',
            'roles',
            'permissions',
            'branches',
            'staffProfile.translations', // Load staff profile with translations
        ]);

        return view('dashboard.users.show', compact('user'));
    }

    public function edit(User $user)
    {

        $roles = Role::all();
        $permissions = Permission::all();
        $branches = Branch::all(); // All branches for editing
        $userRoles = $user->roles->pluck('name')->toArray();
        $userPermissions = $user->getDirectPermissions()->pluck('name')->toArray();
        $userBranches = $user->branches->pluck('id')->toArray(); // Get assigned branch IDs

        return view('dashboard.users.edit', compact('user', 'roles', 'permissions', 'branches', 'userRoles', 'userPermissions', 'userBranches'));
    }

    public function update(UserRequest $request, User $user)
    {

        try {
            $data = $request->validated();
            $avatarUpdated = false;

            // Handle avatar removal first
            if ($request->boolean('remove_avatar') && $user->avatar) {
                if (Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
                $data['avatar'] = null;
                $avatarUpdated = true;

                Log::info('User avatar removed', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'old_avatar' => $user->avatar,
                    'updated_by' => auth()->id(),
                ]);
            }

            // Handle new avatar upload (only if not removing)
            if ($request->hasFile('avatar') && ! $request->boolean('remove_avatar')) {
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }

                $newAvatarPath = 'avatars/'.$this->uploadAvatar($request->file('avatar'));
                $data['avatar'] = $newAvatarPath;
                $avatarUpdated = true;

                Log::info('User avatar updated', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'old_avatar' => $user->avatar,
                    'new_avatar' => $newAvatarPath,
                    'updated_by' => auth()->id(),
                ]);
            }

            // Handle password update
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);

                Log::info('User password updated', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'updated_by' => auth()->id(),
                ]);
            } else {
                unset($data['password']);
            }

            // Remove validation-only fields
            unset($data['remove_avatar'], $data['password_confirmation'], $data['roles'], $data['permissions'], $data['branches']);

            $data['updated_by'] = auth()->id();
            $user->update($data);

            // Sync roles
            $oldRoles = $user->roles->pluck('name')->toArray();
            if ($request->has('roles')) {
                $user->syncRoles($request->roles);

                Log::info('User roles updated', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'old_roles' => $oldRoles,
                    'new_roles' => $request->roles,
                    'updated_by' => auth()->id(),
                ]);
            } else {
                $user->syncRoles([]);

                Log::info('All user roles removed', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'old_roles' => $oldRoles,
                    'updated_by' => auth()->id(),
                ]);
            }

            // Sync direct permissions
            $oldPermissions = $user->getDirectPermissions()->pluck('name')->toArray();
            if ($request->has('permissions')) {
                $user->syncPermissions($request->permissions);

                Log::info('User permissions updated', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'old_permissions' => $oldPermissions,
                    'new_permissions' => $request->permissions,
                    'updated_by' => auth()->id(),
                ]);
            } else {
                $user->syncPermissions([]);

                Log::info('All user direct permissions removed', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'old_permissions' => $oldPermissions,
                    'updated_by' => auth()->id(),
                ]);
            }

            // Sync branches
            $oldBranches = $user->branches->pluck('id')->toArray();
            if ($request->has('branches')) {
                $user->branches()->sync($request->branches);

                Log::info('User branches updated', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'old_branches' => $oldBranches,
                    'new_branches' => $request->branches,
                    'updated_by' => auth()->id(),
                ]);
            } else {
                $user->branches()->sync([]);

                Log::info('All user branches removed', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'old_branches' => $oldBranches,
                    'updated_by' => auth()->id(),
                ]);
            }

            // Prepare success message
            $rolesCount = $request->has('roles') ? count($request->roles) : 0;
            $permissionsCount = $request->has('permissions') ? count($request->permissions) : 0;
            $branchesCount = $request->has('branches') ? count($request->branches) : 0;

            $assignmentDetails = [];
            if ($rolesCount > 0) {
                $assignmentDetails[] = "{$rolesCount} role(s)";
            }
            if ($permissionsCount > 0) {
                $assignmentDetails[] = "{$permissionsCount} permission(s)";
            }
            if ($branchesCount > 0) {
                $assignmentDetails[] = "{$branchesCount} branch(es)";
            }

            $assignmentText = ! empty($assignmentDetails)
                ? ' with '.implode(', ', $assignmentDetails)
                : '';

            $avatarText = '';
            if ($avatarUpdated) {
                $avatarText = $request->boolean('remove_avatar') ? ' (avatar removed)' : ' (avatar updated)';
            }

            Swal::success([
                'title' => __('dashboard.users.userController.update_success_title'),
                'text' => __(
                    'dashboard.users.userController.update_success_text',
                    ['name' => $user->name, 'assignmentText' => $assignmentText, 'avatarText' => $avatarText]
                ),
                'icon' => 'success',
                'timer' => 4000,
                'timerProgressBar' => true,
            ]);

            return redirect()->route('dashboard.users.index');
        } catch (\Exception $e) {
            Swal::error([
                'title' => __('dashboard.users.userController.update_error_title'),
                'text' => __('dashboard.users.userController.update_error_text'),
                'icon' => 'error',
                'timer' => 4000,
                'timerProgressBar' => true,
            ]);

            Log::error('Update user failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id,
                'request_data' => $request->except(['password', 'password_confirmation']),
                'updated_by' => auth()->id(),
            ]);

            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {

        // Prevent users from deleting themselves
        if ($user->id === auth()->id()) {
            Swal::error([
                'title' => __('dashboard.users.userController.destroy_self_error_title'),
                'text' => __('dashboard.users.userController.destroy_self_error_text'),
                'icon' => 'error',
                'confirmButtonText' => __('dashboard.users.userController.destroy_self_confirm_button'),
                'confirmButtonColor' => '#3085d6',
            ]);

            return redirect()->back();
        }

        try {
            $userName = $user->name;

            // Log the attempt
            \Log::info('User delete attempt', [
                'user_id' => $user->id,
                'user_name' => $userName,
                'attempted_by' => auth()->id(),
                'ip' => request()->ip(),
            ]);

            // Check for users with important roles (same as bulk delete)
            $protectedRoles = ['super-admin', 'admin']; // Adjust as needed
            $hasProtectedRole = $user->roles()->whereIn('name', $protectedRoles)->exists();

            if ($hasProtectedRole) {
                $userRoles = $user->roles()->whereIn('name', $protectedRoles)->pluck('label')->toArray();

                Swal::error([
                    'title' => __('dashboard.users.userController.destroy_protected_error_title'),
                    'text' => __(
                        'dashboard.users.userController.destroy_protected_error_text',
                        ['name' => $userName, 'roles' => implode(', ', $userRoles)]
                    ),
                    'icon' => 'error',
                    'confirmButtonText' => __('dashboard.users.userController.destroy_protected_confirm_button'),
                    'confirmButtonColor' => '#dc3545',
                ]);

                return redirect()->back();
            }

            // Perform deletion in transaction (same as bulk delete)
            \DB::transaction(function () use ($user) {
                // Delete related data first if needed
                // Example: Delete user sessions, tokens, etc.
                \DB::table('sessions')->where('user_id', $user->id)->delete();

                // Delete avatar if exists
                if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                    \Storage::disk('public')->delete($user->avatar);
                }

                // Delete the user (roles and permissions will be automatically detached)
                $user->delete();
            });

            // Log successful deletion
            \Log::info('User delete successful', [
                'deleted_user' => [
                    'id' => $user->id,
                    'name' => $userName,
                    'email' => $user->email,
                ],
                'deleted_by' => auth()->id(),
            ]);

            Swal::success([
                'title' => __('dashboard.users.userController.destroy_success_title'),
                'text' => __(
                    'dashboard.users.userController.destroy_success_text',
                    ['name' => $userName]
                ),
                'icon' => 'success',
                'confirmButtonText' => __('dashboard.users.userController.destroy_success_confirm_button'),
                'confirmButtonColor' => '#28a745',
                'timer' => 3000,
                'timerProgressBar' => true,
            ]);
        } catch (\Exception $e) {
            // Log the error
            \Log::error('User delete failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id ?? null,
                'user_name' => $user->name ?? 'Unknown',
                'attempted_by' => auth()->id(),
            ]);

            Swal::error([
                'title' => __('dashboard.users.userController.destroy_error_title'),
                'text' => __('dashboard.users.userController.destroy_error_text'),
                'icon' => 'error',
                'confirmButtonText' => __('dashboard.users.userController.destroy_error_confirm_button'),
                'confirmButtonColor' => '#dc3545',
                'footer' => config('app.debug')
                    ? __(
                        'dashboard.users.userController.destroy_error_footer_debug',
                        ['error' => $e->getMessage()]
                    )
                    : __('dashboard.users.userController.destroy_error_footer'),
            ]);
        }

        return redirect()->route('dashboard.users.index');
    }

    /**
     * Toggle user status (active/inactive)
     */
    public function toggleStatus(User $user)
    {

        // Prevent deactivating self
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.users.userController.toggle_status_self_error_text'),
                'toast' => [
                    'title' => __('dashboard.users.userController.toggle_status_self_error_title'),
                    'text' => __('dashboard.users.userController.toggle_status_self_error_text'),
                    'icon' => 'warning',
                ],
            ], 422);
        }

        try {
            $newStatus = ! $user->is_active;
            $user->update([
                'is_active' => $newStatus,
                'updated_by' => auth()->id(),
            ]);

            $statusText = $newStatus ? 'activated' : 'deactivated';
            $icon = $newStatus ? 'success' : 'info';

            return response()->json([
                'success' => true,
                'message' => __(
                    'dashboard.users.userController.toggle_status_success_message',
                    ['name' => $user->name, 'status' => $statusText]
                ),
                'is_active' => $newStatus,
                'toast' => [
                    'title' => __(
                        $newStatus
                        ? 'dashboard.users.userController.toggle_status_success_title_activated'
                        : 'dashboard.users.userController.toggle_status_success_title_deactivated'
                    ),
                    'text' => __(
                        $newStatus
                        ? 'dashboard.users.userController.toggle_status_success_text_activated'
                        : 'dashboard.users.userController.toggle_status_success_text_deactivated',
                        ['name' => $user->name]
                    ),
                    'icon' => $icon,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.users.userController.toggle_status_error_text'),
                'toast' => [
                    'title' => __('dashboard.users.userController.toggle_status_error_title'),
                    'text' => __('dashboard.users.userController.toggle_status_error_text'),
                    'icon' => 'error',
                ],
            ], 500);
        }
    }

    /**
     * Bulk delete users with comprehensive error handling
     */
    public function bulkDelete(Request $request)
    {

        // Validate the request
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id|integer',
        ], [
            'user_ids.required' => __('dashboard.users.userController.bulk_delete_validation_required'),
            'user_ids.array' => __('dashboard.users.userController.bulk_delete_validation_array'),
            'user_ids.min' => __('dashboard.users.userController.bulk_delete_validation_min'),
            'user_ids.*.exists' => __('dashboard.users.userController.bulk_delete_validation_exists'),
            'user_ids.*.integer' => __('dashboard.users.userController.bulk_delete_validation_integer'),
        ]);

        try {
            $userIds = $request->user_ids;
            $currentUserId = auth()->id();

            // Prevent deleting current user
            $filteredIds = array_filter($userIds, function ($id) use ($currentUserId) {
                return $id != $currentUserId;
            });

            if (count($filteredIds) !== count($userIds)) {
                Swal::warning([
                    'title' => __('dashboard.users.userController.bulk_delete_self_warning_title'),
                    'text' => __('dashboard.users.userController.bulk_delete_self_warning_text'),
                    'icon' => 'warning',
                ]);
            }

            if (empty($filteredIds)) {
                Swal::info([
                    'title' => __('dashboard.users.userController.bulk_delete_no_valid_title'),
                    'text' => __('dashboard.users.userController.bulk_delete_no_valid_text'),
                    'icon' => 'info',
                ]);

                return redirect()->back();
            }

            // Get user details before deletion for logging
            $usersToDelete = User::whereIn('id', $filteredIds)->get(['id', 'name', 'email']);
            $userNames = $usersToDelete->pluck('name')->toArray();

            // Check for users with important roles (optional)
            $protectedRoles = ['super-admin', 'admin']; // Adjust as needed
            $protectedUsers = User::whereIn('id', $filteredIds)
                ->whereHas('roles', function ($q) use ($protectedRoles) {
                    $q->whereIn('name', $protectedRoles);
                })
                ->get(['id', 'name']);

            if ($protectedUsers->count() > 0) {
                $protectedNames = $protectedUsers->pluck('name')->toArray();
                Swal::error([
                    'title' => __('dashboard.users.userController.bulk_delete_protected_error_title'),
                    'text' => __(
                        'dashboard.users.userController.bulk_delete_protected_error_text',
                        ['names' => implode(', ', $protectedNames)]
                    ),
                    'icon' => 'error',
                ]);

                return redirect()->back();
            }

            // Perform the deletion in a transaction
            \DB::transaction(function () use ($filteredIds, $usersToDelete) {
                // Delete related data first if needed
                // Example: Delete user sessions, tokens, etc.
                \DB::table('sessions')->whereIn('user_id', $filteredIds)->delete();

                // Delete user avatars from storage
                foreach ($usersToDelete as $user) {
                    if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                        \Storage::disk('public')->delete($user->avatar);
                    }
                }

                // Finally delete the users (roles and permissions will be automatically detached)
                User::whereIn('id', $filteredIds)->delete();
            });

            $deletedCount = count($filteredIds);
            $displayNames = count($userNames) > 5
                ? implode(', ', array_slice($userNames, 0, 5)).' and '.(count($userNames) - 5).' more'
                : implode(', ', $userNames);

            Swal::success([
                'title' => __('dashboard.users.userController.bulk_delete_success_title'),
                'text' => __(
                    'dashboard.users.userController.bulk_delete_success_text',
                    ['count' => $deletedCount, 'names' => $displayNames]
                ),
                'icon' => 'success',
                'timer' => 5000,
                'timerProgressBar' => true,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Swal::error([
                'title' => __('dashboard.users.userController.bulk_delete_validation_error_title'),
                'text' => $e->getMessage(),
                'icon' => 'error',
            ]);

            return redirect()->back();
        } catch (\Exception $e) {
            // Log the error
            \Log::error('Bulk delete failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_ids' => $request->user_ids ?? [],
                'user' => $currentUserId,
            ]);

            Swal::error([
                'title' => __('dashboard.users.userController.bulk_delete_error_title'),
                'text' => __('dashboard.users.userController.bulk_delete_error_text'),
                'icon' => 'error',
                'footer' => config('app.debug')
                    ? __(
                        'dashboard.users.userController.bulk_delete_error_footer_debug',
                        ['error' => $e->getMessage()]
                    )
                    : __('dashboard.users.userController.bulk_delete_error_footer'),
            ]);
        }

        return redirect()->route('dashboard.users.index');
    }

    /**
     * Alternative AJAX-friendly bulk delete method
     */
    public function bulkDeleteAjax(Request $request)
    {

        // Same validation as above
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id|integer',
        ], [
            'user_ids.required' => __('dashboard.users.userController.bulk_delete_validation_required'),
            'user_ids.array' => __('dashboard.users.userController.bulk_delete_validation_array'),
            'user_ids.min' => __('dashboard.users.userController.bulk_delete_validation_min'),
            'user_ids.*.exists' => __('dashboard.users.userController.bulk_delete_validation_exists'),
            'user_ids.*.integer' => __('dashboard.users.userController.bulk_delete_validation_integer'),
        ]);

        try {
            $userIds = $request->user_ids;
            $currentUserId = auth()->id();

            // Filter out current user
            $filteredIds = array_filter($userIds, function ($id) use ($currentUserId) {
                return $id != $currentUserId;
            });

            if (empty($filteredIds)) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.users.userController.bulk_delete_ajax_no_valid_message'),
                ], 422);
            }

            // Get user details before deletion
            $usersToDelete = User::whereIn('id', $filteredIds)->get(['id', 'name', 'email']);

            // Perform deletion
            \DB::transaction(function () use ($filteredIds, $usersToDelete) {
                // Delete related data and avatars
                foreach ($usersToDelete as $user) {
                    if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                        \Storage::disk('public')->delete($user->avatar);
                    }
                }
                User::whereIn('id', $filteredIds)->delete();
            });

            return response()->json([
                'success' => true,
                'message' => __(
                    'dashboard.users.userController.bulk_delete_success_text',
                    [
                        'count' => count($filteredIds),
                        'names' => implode(', ', $usersToDelete->pluck('name')->toArray()),
                    ]
                ),
                'deleted_count' => count($filteredIds),
                'deleted_users' => $usersToDelete->pluck('name')->toArray(),
            ]);
        } catch (\Exception $e) {
            \Log::error('AJAX bulk delete failed', [
                'error' => $e->getMessage(),
                'user_ids' => $request->user_ids ?? [],
            ]);

            return response()->json([
                'success' => false,
                'message' => __('dashboard.users.userController.bulk_delete_ajax_error_message'),
                'error' => config('app.debug')
                    ? $e->getMessage()
                    : __('dashboard.users.userController.bulk_delete_ajax_error_debug'),
            ], 500);
        }
    }

    /**
     * Resend verification email
     */
    public function resendVerification(User $user)
    {

        if ($user->hasVerifiedEmail()) {
            Swal::info([
                'title' => __('dashboard.users.userController.resend_verification_already_verified_title'),
                'text' => __('dashboard.users.userController.resend_verification_already_verified_text'),
                'icon' => 'info',
            ]);

            return redirect()->back();
        }

        try {
            event(new Registered($user));

            Swal::toastSuccess([
                'title' => __('dashboard.users.userController.resend_verification_success_title'),
                'text' => __(
                    'dashboard.users.userController.resend_verification_success_text',
                    ['email' => $user->email]
                ),
                'position' => 'top-end',
                'timer' => 3000,
            ]);
        } catch (\Exception $e) {
            Swal::toastError([
                'title' => __('dashboard.users.userController.resend_verification_error_title'),
                'text' => __('dashboard.users.userController.resend_verification_error_text'),
                'position' => 'top-end',
                'timer' => 4000,
            ]);
        }

        return redirect()->back();
    }

    /**
     * Upload avatar file
     */
    private function uploadAvatar($file)
    {
        $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
        $file->storeAs('avatars', $filename, 'public');

        return $filename;
    }

    /**
     * Show staff profile for a user
     */
    public function showStaffProfile(User $user)
    {
        $profile = $user->staffProfile;
        if (! $profile) {
            $profile = new StaffProfile;
            $profile->user_id = $user->id;
        }

        return view('dashboard.users.staff-profile', compact('user', 'profile'));
    }

    /**
     * Update staff profile (admin)
     */
    public function updateStaffProfile(Request $request, User $user)
    {

        $request->validate([
            'job_title_ar' => 'required|string|max:255',
            'job_title_en' => 'nullable|string|max:255',
            'bio_ar' => 'required|string|max:2000',
            'bio_en' => 'nullable|string|max:2000',
            'hire_date' => 'nullable|date',
            'salary_notes' => 'nullable|string|max:500',
            'skills' => 'nullable|string', // Accept as JSON string
            'is_public' => 'boolean',
            'public_order' => 'nullable|integer|min:0',
        ]);

        try {
            $profile = $user->staffProfile ?? new StaffProfile;
            $profile->user_id = $user->id;
            $profile->hire_date = $request->hire_date;
            $profile->salary_notes = $request->salary_notes;

            // Handle skills - decode JSON from frontend
            $skills = [];
            if ($request->filled('skills')) {
                $decodedSkills = json_decode($request->skills, true);
                if (is_array($decodedSkills)) {
                    $skills = $decodedSkills;
                }
            }
            $profile->skills = $skills;

            $profile->is_public = $request->boolean('is_public', false);
            $profile->public_order = $request->public_order ?? 0;
            $profile->created_by = auth()->id();
            $profile->updated_by = auth()->id();
            $profile->save();

            // Handle translations
            $profile->setTranslation('job_title', $request->job_title_ar, 'ar');
            if ($request->filled('job_title_en')) {
                $profile->setTranslation('job_title', $request->job_title_en, 'en');
            }

            $profile->setTranslation('bio', $request->bio_ar, 'ar');
            if ($request->filled('bio_en')) {
                $profile->setTranslation('bio', $request->bio_en, 'en');
            }

            Swal::success([
                'title' => __('dashboard.users.staff_profile_updated'),
                'text' => __('dashboard.users.staff_profile_updated_success', ['name' => $user->name]),
                'icon' => 'success',
            ]);

            return redirect()->route('dashboard.users.show', $user);
        } catch (\Exception $e) {
            Log::error('Staff profile update failed', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
            ]);

            Swal::error([
                'title' => __('dashboard.users.staff_profile_update_failed'),
                'text' => __('dashboard.users.staff_profile_update_error'),
                'icon' => 'error',
            ]);

            return redirect()->back()->withInput();
        }
    }
}
